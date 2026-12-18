<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('email')->unique();
            $t->string('phone')->nullable();
            $t->string('company')->nullable();
            $t->string('group')->nullable()->index();
            $t->string('status')->default('subscribed'); // subscribed, unsubscribed, bounced
            $t->string('source')->nullable();
            $t->string('token')->unique();
            $t->timestamp('unsubscribed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('campaigns', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('subject');
            $t->string('preheader')->nullable();
            $t->string('from_name')->nullable();
            $t->string('reply_to')->nullable();
            $t->string('group')->nullable();
            $t->longText('body')->nullable();
            $t->string('status')->default('draft'); // draft, scheduled, sending, sent, paused
            $t->timestamp('scheduled_at')->nullable();
            $t->timestamp('started_at')->nullable();
            $t->timestamp('finished_at')->nullable();
            $t->timestamps();
        });

        Schema::create('campaign_recipients', function (Blueprint $t) {
            $t->id();
            $t->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $t->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $t->string('token')->unique();
            $t->string('status')->default('pending'); // pending, sent, failed, skipped
            $t->timestamp('sent_at')->nullable();
            $t->timestamp('opened_at')->nullable();
            $t->unsignedInteger('open_count')->default(0);
            $t->timestamp('clicked_at')->nullable();
            $t->unsignedInteger('click_count')->default(0);
            $t->text('error')->nullable();
            $t->timestamps();
            $t->unique(['campaign_id', 'contact_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_recipients');
        Schema::dropIfExists('campaigns');
        Schema::dropIfExists('contacts');
    }
};