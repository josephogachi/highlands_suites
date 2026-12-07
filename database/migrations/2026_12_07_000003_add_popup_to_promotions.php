<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotions', fn (Blueprint $t) => $t->boolean('popup')->default(false)->after('url'));
    }

    public function down(): void
    {
        Schema::table('promotions', fn (Blueprint $t) => $t->dropColumn('popup'));
    }
};