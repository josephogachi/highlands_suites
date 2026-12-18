<?php

namespace App\Filament\Pages;

use App\Models\Contact;
use App\Support\ContactImporter;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\WithFileUploads;
use UnitEnum;

class ImportContacts extends Page
{
    use WithFileUploads;

    protected string $view = 'filament.pages.import-contacts';

    protected static string|UnitEnum|null $navigationGroup = 'Marketing';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpTray;
    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasSection('marketing') ?? false;
    }

    public $file = null;
    public array $rows = [];
    public string $group = '';
    public bool $consent = false;
    public ?string $problem = null;

    public function getTitle(): string
    {
        return 'Import contacts';
    }

    public static function getNavigationLabel(): string
    {
        return 'Import contacts';
    }

    // Runs as soon as a file is chosen: reads it and shows the table for checking.
    public function updatedFile(): void
    {
        $this->rows = [];
        $this->problem = null;
        if (! $this->file) return;

        try {
            $rows = ContactImporter::read($this->file->getRealPath(), $this->file->getClientOriginalExtension());
            $existing = Contact::whereIn('email', array_column($rows, 'email'))->pluck('email')->all();
            $this->rows = array_map(fn ($r) => $r + ['exists' => in_array($r['email'], $existing)], $rows);
            if (! $this->rows) $this->problem = 'No email addresses were found in that file.';
        } catch (\Throwable $e) {
            report($e);
            $this->problem = $e->getMessage();
        }
    }

    public function removeRow(int $i): void
    {
        unset($this->rows[$i]);
        $this->rows = array_values($this->rows);
    }

    public function import(): void
    {
        if (! $this->consent) {
            Notification::make()->title('Please tick the box to confirm these people agreed to hear from you')->warning()->send();
            return;
        }

        $created = $updated = $skipped = 0;
        foreach ($this->rows as $r) {
            $email = strtolower(trim($r['email'] ?? ''));
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) { $skipped++; continue; }

            $data = array_filter([
                'name' => trim($r['name'] ?? '') ?: null, 'phone' => trim($r['phone'] ?? '') ?: null,
                'company' => trim($r['company'] ?? '') ?: null, 'group' => trim($this->group) ?: null,
            ]);

            // People who already unsubscribed stay unsubscribed.
            if ($contact = Contact::where('email', $email)->first()) {
                $contact->fill($data)->save();
                $updated++;
            } else {
                Contact::create($data + ['email' => $email, 'status' => 'subscribed', 'source' => 'Import '.now()->toDateString()]);
                $created++;
            }
        }

        Notification::make()->title("Imported: {$created} new, {$updated} updated, {$skipped} skipped")->success()->send();
        $this->reset(['rows', 'file', 'group', 'consent', 'problem']);
    }

    public function groups(): array
    {
        return Contact::whereNotNull('group')->distinct()->orderBy('group')->pluck('group')->all();
    }
}