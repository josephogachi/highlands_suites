<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $t) {
            $t->unsignedSmallInteger('units')->default(1)->after('price');
        });

        Schema::create('payment_settings', function (Blueprint $t) {
            $t->id();
            $t->boolean('mpesa_enabled')->default(false);
            $t->string('mpesa_env')->default('sandbox');
            $t->string('mpesa_shortcode')->nullable();
            $t->text('mpesa_consumer_key')->nullable();
            $t->text('mpesa_consumer_secret')->nullable();
            $t->text('mpesa_passkey')->nullable();
            $t->boolean('paypal_enabled')->default(false);
            $t->string('paypal_mode')->default('sandbox');
            $t->string('paypal_client_id')->nullable();
            $t->text('paypal_secret')->nullable();
            $t->boolean('stripe_enabled')->default(false);
            $t->string('stripe_key')->nullable();
            $t->text('stripe_secret')->nullable();
            $t->text('stripe_webhook_secret')->nullable();
            $t->timestamps();
        });

        Schema::create('channels', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('url')->nullable();
            $t->string('logo')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('channels');
        Schema::dropIfExists('payment_settings');
        Schema::table('rooms', fn (Blueprint $t) => $t->dropColumn('units'));
    }
};