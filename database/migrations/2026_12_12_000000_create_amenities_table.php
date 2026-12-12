<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amenities', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('name');
            $t->string('tagline')->nullable();
            $t->text('about')->nullable();
            $t->string('hours')->nullable();
            $t->json('features')->nullable();
            $t->string('cover')->nullable();
            $t->json('photos')->nullable();
            $t->unsignedSmallInteger('sort_order')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        // The four amenities already on the home page. Edit the wording, hours and photos in the admin.
        $rows = [
            ['pool', 'Rooftop swimming pool', 'Swim above the city', 'Guests of Highlands Suites can use the rooftop swimming pool.'],
            ['gym', 'Gym', 'Train on your own schedule', 'Guests of Highlands Suites can use our gym.'],
            ['restaurant', 'Restaurant', 'Eat in, or have it brought to you', 'Our restaurant serves guests, and meals can be brought to your apartment.'],
            ['conference', 'Conference room', 'A room for meetings and events', 'Our conference room is available for meetings and events. Contact us for rates and availability.'],
        ];
        foreach ($rows as $i => [$slug, $name, $tagline, $about]) {
            DB::table('amenities')->insert([
                'slug' => $slug, 'name' => $name, 'tagline' => $tagline, 'about' => $about,
                'sort_order' => $i, 'active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('amenities');
    }
};