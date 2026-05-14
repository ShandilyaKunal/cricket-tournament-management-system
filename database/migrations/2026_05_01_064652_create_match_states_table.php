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
        Schema::create('match_states', function (Blueprint $table) {
        $table->id();

        $table->foreignId('match_id')
      ->constrained('match_fixtures')
      ->cascadeOnDelete();

        $table->integer('innings')->default(1);

        // 🔥 SINGLE / DOUBLE BATSMAN MODE
        $table->integer('batting_mode')->default(2); // 1 = single, 2 = normal

        // 🔥 CURRENT PLAYERS
        $table->unsignedBigInteger('striker_id')->nullable();
        $table->unsignedBigInteger('non_striker_id')->nullable();
        $table->unsignedBigInteger('bowler_id')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_states');
    }
};
