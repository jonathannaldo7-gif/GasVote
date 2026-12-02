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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voting_event_id')->constrained('voting_events')->cascadeOnDelete();
            $table->string('number', 10);
            $table->string('name');
            $table->string('bio')->nullable();
            $table->string('image')->default('images/candidate-nara.png');
            $table->string('theme', 20)->default('lavender');
            $table->unsignedBigInteger('votes_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
