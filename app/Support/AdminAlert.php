<?php

namespace App\Support;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

// Sends a bell notification to every admin. Failures are logged and never reach the guest.
class AdminAlert
{
    public static function send(string $title, string $body, ?string $url = null, string $level = 'info'): void
    {
        try {
            $admins = User::where('is_admin', true)->get();
            if ($admins->isEmpty()) return;

            $note = Notification::make()->title($title)->body($body);
            $note = match ($level) {
                'success' => $note->success(), 'warning' => $note->warning(), 'danger' => $note->danger(), default => $note->info(),
            };
            if ($url) $note->actions([Action::make('open')->label('Open')->url($url)->button()]);

            $note->sendToDatabase($admins);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}