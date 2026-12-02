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
        Schema::create('voting_events', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('description');
            $table->string('tagline')->default('Dukung jagoanmu.');
            $table->string('banner')->default('images/event-1.png');
            $table->string('status', 20)->default('berlangsung');
            $table->string('date_label');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voting_events');
    }
};
