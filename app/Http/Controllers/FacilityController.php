<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\FacilityRequest;
use App\Support\AdminAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Booking requests and custom quotes for the pool, gym, sky lounge, conference room and restaurant.
class FacilityController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $amenity = Amenity::where('slug', $slug)->where('active', true)->firstOrFail();
        $back = fn () => redirect(route('amenity', $amenity->slug).'#request');

        // Bots fill the hidden field; they get the same thank-you and nothing is saved.
        if ($request->filled('hs_extra')) {
            return $back()->with('facility_sent', ['reference' => 'FR-000000', 'type' => 'booking']);
        }

        try {
            $d = $request->validate([
                'type'       => 'required|in:booking,quote',
                'package_id' => 'nullable|integer',
                'date'       => 'nullable|date|after_or_equal:today',
                'time'       => 'nullable|string|max:20',
                'adults'     => 'required|integer|min:1|max:500',
                'children'   => 'nullable|integer|min:0|max:500',
                'notes'      => 'nullable|string|max:2000',
                'name'       => 'required|string|max:120',
                'email'      => 'required|email|max:160',
                'phone'      => 'required|string|max:40',
            ]);
        } catch (ValidationException $e) {
            return $back()->withErrors($e->errors())->withInput();
        }

        $package = ! empty($d['package_id']) ? $amenity->packages()->where('active', true)->find($d['package_id']) : null;
        $children = (int) ($d['children'] ?? 0);
        $people = $d['adults'] + $children;
        $booking = $d['type'] === 'booking';

        $fail = fn (string $field, string $msg) => $back()->withErrors([$field => $msg])->withInput();
        if ($booking && ! $package) return $fail('package_id', 'Please choose a package.');
        if ($booking && empty($d['date'])) return $fail('date', 'Please choose a date.');
        if ($booking && $amenity->max_group && $people > $amenity->max_group) {
            return $fail('adults', "This is for up to {$amenity->max_group} people. For a larger group, please choose a custom quote.");
        }

        $estimate = ($booking && $package && $package->adult_price !== null)
            ? $package->adult_price * $d['adults'] + ($package->child_price ?? $package->adult_price) * $children
            : null;

        $req = FacilityRequest::create([
            'reference' => 'FR-'.strtoupper(Str::random(6)), 'amenity_id' => $amenity->id, 'package_id' => $booking ? $package?->id : null,
            'type' => $d['type'], 'name' => $d['name'], 'email' => $d['email'], 'phone' => $d['phone'],
            'date' => $d['date'] ?? null, 'time' => $d['time'] ?? null, 'adults' => $d['adults'], 'children' => $children,
            'estimate' => $estimate, 'notes' => $d['notes'] ?? null,
        ]);

        $kind = $booking ? 'booking request' : 'quote request';
        $summary = collect([
            'Reference: '.$req->reference,
            $amenity->name.($req->package ? ', '.$req->package->name : ''),
            $req->date ? 'Date: '.$req->date->format('D j M Y').($req->time ? ' at '.$req->time : '') : null,
            'People: '.$req->adults.' adults'.($children ? ', '.$children.' children' : ''),
            $estimate !== null ? 'Estimated total: KES '.number_format($estimate) : null,
            $req->notes ? "Notes: {$req->notes}" : null,
        ])->filter()->implode("\n");

        AdminAlert::send(($booking ? 'New booking request: ' : 'New quote request: ').$amenity->name, "{$req->name}, {$people} people", url("/admin/facility-requests/{$req->id}/edit"));

        $reservations = config('hotel.emails.Reservations');
        try {
            Mail::raw("New {$kind}\n\n{$summary}\n\nName: {$req->name}\nEmail: {$req->email}\nPhone: {$req->phone}\n\nOpen it in the admin: ".url("/admin/facility-requests/{$req->id}/edit"),
                fn ($m) => $m->to($reservations)->replyTo($req->email, $req->name)->subject(ucfirst($kind).' for '.$amenity->name.' ('.$req->reference.')'));
        } catch (\Throwable $e) {
            report($e);
        }
        try {
            Mail::raw("Hello {$req->name},\n\nThank you for your {$kind} to ".config('hotel.name').".\n\n{$summary}\n\nOur team will check availability and reply to confirm. Advance reservation is required, so your request is confirmed once we reply.\n\n"
                .config('hotel.name')."\n".config('hotel.phone')."\n".config('hotel.address'),
                fn ($m) => $m->to($req->email)->replyTo($reservations)->subject('We received your '.$kind.' ('.$req->reference.')'));
        } catch (\Throwable $e) {
            report($e);
        }

        return $back()->with('facility_sent', ['reference' => $req->reference, 'type' => $d['type']]);
    }
}