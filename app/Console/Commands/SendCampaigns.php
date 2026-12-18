<?php

namespace App\Console\Commands;

use App\Mail\CampaignMail;
use App\Models\Campaign;
use App\Models\CampaignRecipient;
use App\Models\Contact;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SendCampaigns extends Command
{
    protected $signature = 'campaigns:dispatch';
    protected $description = 'Start due campaigns and send their emails in small batches.';

    public function handle(): int
    {
        // 1. Start campaigns whose time has come: build the list of people to send to.
        Campaign::where('status', 'scheduled')
            ->where(fn ($q) => $q->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now()))
            ->get()->each(function (Campaign $c) {
                Contact::where('status', 'subscribed')->when($c->group, fn ($q, $g) => $q->where('group', $g))->get()
                    ->each(fn ($ct) => CampaignRecipient::firstOrCreate(
                        ['campaign_id' => $c->id, 'contact_id' => $ct->id], ['token' => Str::random(40)]));
                $c->update(['status' => 'sending', 'started_at' => now()]);
            });

        // 2. Send one small batch, so the hosting email limit is never hit.
        $batch = CampaignRecipient::with(['campaign', 'contact'])->where('status', 'pending')
            ->whereHas('campaign', fn ($q) => $q->where('status', 'sending'))
            ->orderBy('id')->limit(max(1, (int) config('marketing.per_minute')))->get();

        foreach ($batch as $r) {
            if ($r->contact->status !== 'subscribed') {
                $r->update(['status' => 'skipped']);
                continue;
            }
            try {
                $mail = (new CampaignMail($r->campaign, $r->contact, $r))->to($r->contact->email, $r->contact->name);
                Mail::mailer(config('marketing.mailer') ?: null)->send($mail);
                $r->update(['status' => 'sent', 'sent_at' => now()]);
            } catch (\Throwable $e) {
                $r->update(['status' => 'failed', 'error' => Str::limit($e->getMessage(), 500)]);
                report($e);
            }
        }

        // 3. Mark finished campaigns.
        Campaign::where('status', 'sending')->get()->each(function (Campaign $c) {
            if (! $c->recipients()->where('status', 'pending')->exists()) {
                $c->update(['status' => 'sent', 'finished_at' => now()]);
            }
        });

        return self::SUCCESS;
    }
}