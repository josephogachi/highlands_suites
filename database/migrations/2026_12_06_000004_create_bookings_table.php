<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->foreignId('room_id')->constrained()->restrictOnDelete();
            $t->date('checkin');
            $t->date('checkout');
            $t->unsignedTinyInteger('guests');
            $t->string('name');
            $t->string('email');
            $t->string('phone');
            $t->unsignedInteger('total')->default(0);
            $t->string('status')->default('pending');
            $t->string('payment_status')->default('unpaid');
            $t->string('payment_method')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};