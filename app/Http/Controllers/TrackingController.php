<?php

namespace App\Http\Controllers;

use App\Models\CampaignRecipient;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class TrackingController extends Controller
{
    public static function sign(string $token, string $u): string
    {
        return hash_hmac('sha256', $token.'|'.$u, config('app.key'));
    }

    // A 1 pixel picture inside each email. Loading it is counted as an open.
    public function open(string $token)
    {
        if ($r = CampaignRecipient::where('token', $token)->first()) {
            $r->forceFill(['opened_at' => $r->opened_at ?? now(), 'open_count' => $r->open_count + 1])->save();
        }

        return response(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'), 200, [
            'Content-Type' => 'image/gif', 'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    // Links in the email come here first, are counted, then sent on. The signature stops anyone
    // using this address to bounce people to other sites.
    public function click(Request $request, string $token)
    {
        $u = (string) $request->query('u');
        abort_unless(hash_equals(self::sign($token, $u), (string) $request->query('s')), 404);

        $url = base64_decode(strtr($u, '-_', '+/'));
        abort_unless(preg_match('#^https?://#i', $url), 404);

        if ($r = CampaignRecipient::where('token', $token)->first()) {
            $r->forceFill([
                'clicked_at' => $r->clicked_at ?? now(), 'click_count' => $r->click_count + 1, 'opened_at' => $r->opened_at ?? now(),
            ])->save();
        }

        return redirect()->away($url);
    }

    public function unsubscribeForm(string $token)
    {
        return view('marketing.unsubscribe', ['hotel' => config('hotel'), 'contact' => Contact::where('token', $token)->firstOrFail(), 'done' => false]);
    }

    // Also used by the one-click unsubscribe button that Gmail and others show.
    public function unsubscribe(Request $request, string $token)
    {
        $contact = Contact::where('token', $token)->firstOrFail();
        $contact->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()]);

        return view('marketing.unsubscribe', ['hotel' => config('hotel'), 'contact' => $contact, 'done' => true]);
    }

    // Lets a web address start the sender, for hosts without Terminal.
    public function run(string $token)
    {
        $secret = config('marketing.cron_token');
        abort_unless($secret && hash_equals($secret, $token), 404);

        Artisan::call('campaigns:dispatch');

        return response('ok', 200, ['Content-Type' => 'text/plain']);
    }
}