<?php

namespace App\Filament\Resources\Campaigns;

use App\Filament\Resources\Campaigns\Pages\CreateCampaign;
use App\Filament\Resources\Campaigns\Pages\EditCampaign;
use App\Filament\Resources\Campaigns\Pages\ListCampaigns;
use App\Mail\CampaignMail;
use App\Models\Campaign;
use App\Models\Contact;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use UnitEnum;

class CampaignResource extends Resource
{
    protected static ?string $model = Campaign::class;

    protected static string|UnitEnum|null $navigationGroup = 'Marketing';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Campaign name (only you see this)')->required(),
            TextInput::make('subject')->required()->helperText('You can use {first_name} here, for example "{first_name}, our festive offer".'),
            TextInput::make('preheader')->label('Preview text')->helperText('The grey line some inboxes show after the subject.'),
            TextInput::make('from_name')->label('Sender name')->placeholder('Highlands Suites'),
            TextInput::make('reply_to')->label('Replies go to')->email()->placeholder('reservations@highlandssuites.com'),
            Select::make('group')->label('Send to')->placeholder('All subscribed contacts')
                ->options(fn () => Contact::whereNotNull('group')->distinct()->orderBy('group')->pluck('group', 'group')->all()),
            RichEditor::make('body')->label('Message')->required()->columnSpanFull()
                ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('campaigns')->fileAttachmentsVisibility('public')
                ->helperText('Greet people with {first_name} or {name}, and use {company} if you have it. Add pictures with the attach button.'),
            RichEditor::make('footer')->label('Footer (optional)')->columnSpanFull()
                ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('campaigns')->fileAttachmentsVisibility('public')
                ->helperText('Replaces the standard footer with your own text, logo, pictures or links. The unsubscribe link is always added underneath. Leave empty to use the standard footer.'),
            FileUpload::make('attachments')->label('Attach documents')->multiple()->maxFiles(5)->maxSize(10240)
                ->disk('local')->directory('campaign-attachments')->preserveFilenames()->downloadable()->columnSpanFull()
                ->acceptedFileTypes([
                    'application/pdf', 'text/csv', 'application/csv', 'text/plain', 'application/vnd.ms-excel', 'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                    'image/jpeg', 'image/png',
                ])
                ->helperText('PDF, Word, Excel, PowerPoint, CSV, text or pictures. Up to 5 files of 10 MB each. Keep the total small, because large attachments make emails more likely to land in spam.'),
            Select::make('status')->options([
                'draft' => 'Draft (not sent)', 'scheduled' => 'Scheduled (sends at the time below)',
                'sending' => 'Sending', 'sent' => 'Sent', 'paused' => 'Paused',
            ])->default('draft')->live()->required(),
            DateTimePicker::make('scheduled_at')->label('Send at')->seconds(false)
                ->visible(fn ($get) => $get('status') === 'scheduled')->required(fn ($get) => $get('status') === 'scheduled'),
        ]);
    }

    public static function table(Table $table): Table
    {
        $pct = fn ($part, $whole) => $whole ? $part.' ('.round($part / $whole * 100).'%)' : '-';

        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount([
                'recipients as total_count',
                'recipients as sent_count' => fn ($q) => $q->where('status', 'sent'),
                'recipients as failed_count' => fn ($q) => $q->where('status', 'failed'),
                'recipients as opened_count' => fn ($q) => $q->whereNotNull('opened_at'),
                'recipients as clicked_count' => fn ($q) => $q->whereNotNull('clicked_at'),
            ]))
            ->columns([
                TextColumn::make('name')->searchable()->weight('bold')->description(fn ($record) => $record->subject),
                TextColumn::make('status')->badge()->formatStateUsing(fn ($state) => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'sent' => 'success', 'sending' => 'warning', 'scheduled' => 'info', 'paused' => 'danger', default => 'gray',
                    }),
                TextColumn::make('group')->label('Audience')->formatStateUsing(fn ($state) => $state ?: 'All contacts'),
                TextColumn::make('scheduled_at')->label('Send at')->dateTime('j M Y, H:i')->sortable(),
                TextColumn::make('sent_count')->label('Sent')->formatStateUsing(fn ($state, $record) => $state.' of '.$record->total_count),
                TextColumn::make('opened_count')->label('Opened')->formatStateUsing(fn ($state, $record) => $pct($state, $record->sent_count)),
                TextColumn::make('clicked_count')->label('Clicked')->formatStateUsing(fn ($state, $record) => $pct($state, $record->sent_count)),
                TextColumn::make('failed_count')->label('Failed')->color(fn ($state) => $state ? 'danger' : 'gray'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                ActionGroup::make([
                    Action::make('test')->label('Send test to me')->icon('heroicon-o-paper-airplane')
                        ->action(function (Campaign $record) {
                            $to = auth()->user()->email;
                            $demo = new Contact(['name' => auth()->user()->name ?: 'Test Guest', 'email' => $to, 'company' => 'Your company', 'token' => 'preview']);
                            try {
                                Mail::mailer(config('marketing.mailer') ?: null)->send((new CampaignMail($record, $demo))->to($to));
                                Notification::make()->title("Test sent to {$to}")->success()->send();
                            } catch (\Throwable $e) {
                                report($e);
                                Notification::make()->title('The test could not be sent')->body(Str::limit($e->getMessage(), 200))->danger()->send();
                            }
                        }),
                    Action::make('sendNow')->label('Send now')->icon('heroicon-o-play')->color('success')
                        ->visible(fn (Campaign $r) => in_array($r->status, ['draft', 'scheduled', 'paused']))
                        ->requiresConfirmation()
                        ->modalDescription('This sends the campaign to every subscribed contact in the audience, a few emails each minute.')
                        ->action(function (Campaign $record) {
                            if (blank($record->body) || blank($record->subject)) {
                                Notification::make()->title('Add a subject and a message first')->warning()->send();
                                return;
                            }
                            $record->update(['status' => 'scheduled', 'scheduled_at' => now()]);
                            Notification::make()->title('Queued. Emails start going out within a minute.')->success()->send();
                        }),
                    Action::make('pause')->label('Pause')->icon('heroicon-o-pause')->color('warning')
                        ->visible(fn (Campaign $r) => in_array($r->status, ['scheduled', 'sending']))
                        ->requiresConfirmation()
                        ->action(fn (Campaign $record) => $record->update(['status' => 'paused'])),
                ]),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCampaigns::route('/'),
            'create' => CreateCampaign::route('/create'),
            'edit' => EditCampaign::route('/{record}/edit'),
        ];
    }
}