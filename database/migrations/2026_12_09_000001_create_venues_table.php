<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('venues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('city');
            $table->string('address')->nullable();
            $table->text('facilities')->nullable(); // comma-separated list, as in the Flask version
            $table->text('description')->nullable();
            $table->timestamps();
            $table->index(['city', 'name']);
        });

        Schema::create('venue_sports', function (Blueprint $table) {
            $table->foreignId('venue_id')->constrained('venues')->cascadeOnDelete();
            $table->foreignId('sport_id')->constrained('sports')->cascadeOnDelete();
            $table->primary(['venue_id', 'sport_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venue_sports');
        Schema::dropIfExists('venues');
    }
};
