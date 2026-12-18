<?php

namespace App\Support;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

// Sends a bell notification to the admins, and to staff who have access to that part of the dashboard.
// Failures are logged and never reach the guest.
class AdminAlert
{
    public static function send(string $title, string $body, ?string $url = null, string $level = 'info'): void
    {
        try {
            $section = match (true) {
                str_contains((string) $url, '/admin/bookings') => 'bookings',
                str_contains((string) $url, '/admin/facility-requests') => 'requests',
                str_contains((string) $url, '/admin/enquiries') => 'enquiries',
                str_contains((string) $url, '/admin/reviews') => 'reviews',
                default => null,
            };

            $people = User::where('is_admin', true)->get();
            if ($section) {
                $people = $people->merge(User::where('is_staff', true)->get()
                    ->filter(fn ($u) => in_array($section, $u->permissions ?? [], true)))->unique('id');
            }
            if ($people->isEmpty()) return;

            $note = Notification::make()->title($title)->body($body);
            $note = match ($level) {
                'success' => $note->success(), 'warning' => $note->warning(), 'danger' => $note->danger(), default => $note->info(),
            };
            if ($url) $note->actions([Action::make('open')->label('Open')->url($url)->button()]);

            $note->sendToDatabase($people);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}