<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable();
            $t->boolean('is_admin')->default(false);
        });

        Schema::table('bookings', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->string('name')->nullable();
            $t->string('stay_date')->nullable();
            $t->string('room_no')->nullable();
            $t->string('phone')->nullable();
            // 5 = Excellent ... 1 = Very poor
            foreach (['room', 'food', 'service', 'wifi', 'location', 'value'] as $k) {
                $t->unsignedTinyInteger($k.'_rating')->nullable();
            }
            // 4 = Excellent ... 1 = Poor
            foreach (['checkout', 'staff', 'overall'] as $k) {
                $t->unsignedTinyInteger($k.'_rating')->nullable();
            }
            $t->text('liked')->nullable();
            $t->text('improve')->nullable();
            $t->boolean('contact_me')->default(false);
            $t->boolean('handled')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::table('bookings', function (Blueprint $t) {
            $t->dropConstrainedForeignId('user_id');
        });
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['phone', 'is_admin']));
    }
};