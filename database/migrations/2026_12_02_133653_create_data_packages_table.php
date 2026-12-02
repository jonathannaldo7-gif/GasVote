<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('data_packages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('provider')->default('Telkomsel');
            $table->string('quota');
            $table->unsignedInteger('gb');
            $table->string('detail')->default('30 hari · Kuota nasional');
            $table->string('duration')->default('30 hari');
            $table->unsignedInteger('price');
            $table->unsignedInteger('bonus_votes');
            $table->unsignedSmallInteger('recommended_order')->default(1);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured_landing')->default(true);
            $table->boolean('is_highlighted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_packages');
    }
};
