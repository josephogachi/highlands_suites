<?php

namespace App\Mail;

use App\Http\Controllers\TrackingController;
use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Contact;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Support\Facades\Storage;

class CampaignMail extends Mailable
{
    public function __construct(public Campaign $campaign, public Contact $contact, public ?CampaignRecipient $recipient = null) {}

    // {name}, {first_name}, {company} and {email} are replaced with the contact's details.
    private function merge(string $text): string
    {
        return strtr($text, [
            '{name}' => $this->contact->name ?: 'there',
            '{first_name}' => $this->contact->firstName() ?: 'there',
            '{company}' => $this->contact->company ?: '',
            '{email}' => $this->contact->email,
        ]);
    }

    private function unsubscribeUrl(): string
    {
        return route('unsubscribe', $this->contact->token);
    }

    // Fills in the merge tags, gives images and links their full web address, and wraps links for click tracking.
    private function prepare(string $html): string
    {
        $html = $this->merge($html);
        $html = preg_replace('#(src|href)="/(?!/)#i', '$1="'.rtrim(url('/'), '/').'/', $html);

        if ($this->recipient) {
            $token = $this->recipient->token;
            $html = preg_replace_callback('#href="(https?://[^"]+)"#i', function ($m) use ($token) {
                $u = rtrim(strtr(base64_encode(html_entity_decode($m[1])), '+/', '-_'), '=');

                return 'href="'.route('track.click', ['token' => $token, 'u' => $u, 's' => TrackingController::sign($token, $u)]).'"';
            }, $html);
        }

        return $html;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(config('mail.from.address'), $this->campaign->from_name ?: config('mail.from.name')),
            replyTo: [new Address($this->campaign->reply_to ?: config('hotel.emails.Reservations'), $this->campaign->from_name ?: config('hotel.name'))],
            subject: $this->merge($this->campaign->subject),
        );
    }

    public function headers(): Headers
    {
        return new Headers(text: [
            'List-Unsubscribe' => '<'.$this->unsubscribeUrl().'>',
            'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
        ]);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.campaign', with: [
            'html' => $this->prepare((string) $this->campaign->body),
            'footer' => filled($this->campaign->footer) ? $this->prepare($this->campaign->footer) : null,
            'preheader' => $this->campaign->preheader ? $this->merge($this->campaign->preheader) : null,
            'unsubscribe' => $this->unsubscribeUrl(),
            'pixel' => $this->recipient ? route('track.open', $this->recipient->token) : null,
            'hotel' => config('hotel'),
        ]);
    }

    // Documents attached to the campaign. They are kept in private storage, never on a public web address.
    public function attachments(): array
    {
        return collect($this->campaign->attachments ?? [])
            ->filter(fn ($path) => Storage::disk('local')->exists($path))
            ->map(fn ($path) => Attachment::fromStorageDisk('local', $path)->as(basename($path)))
            ->values()->all();
    }
}