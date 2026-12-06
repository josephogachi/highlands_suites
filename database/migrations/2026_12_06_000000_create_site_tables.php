<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('size')->nullable();
            $t->unsignedTinyInteger('sleeps')->default(2);
            $t->string('bed')->nullable();
            $t->unsignedInteger('price')->default(0);
            $t->string('note')->nullable();
            $t->text('about')->nullable();
            $t->json('features')->nullable();
            $t->json('photos')->nullable();
            $t->string('thumbnail')->nullable();
            $t->string('video')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('promotions', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('tagline')->nullable();
            $t->string('image')->nullable();
            $t->string('url')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('clients', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('logo')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::create('destinations', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('distance')->nullable();
            $t->string('image')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['destinations', 'clients', 'promotions', 'rooms'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};