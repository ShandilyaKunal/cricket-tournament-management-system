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
        Schema::table('match_fixtures', function (Blueprint $table) {
    $table->unsignedBigInteger('toss_winner_id')->nullable();
    $table->string('toss_decision')->nullable(); // bat / bowl
    $table->unsignedBigInteger('batting_team_id')->nullable();
    $table->unsignedBigInteger('bowling_team_id')->nullable();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            //
        });
    }
};
