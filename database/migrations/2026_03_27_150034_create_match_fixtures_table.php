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
        Schema::create('match_fixtures', function (Blueprint $table) {
    $table->id();

    $table->foreignId('tournament_id')->constrained()->onDelete('cascade');

    $table->foreignId('team1_id')->constrained('teams')->onDelete('cascade');
    $table->foreignId('team2_id')->constrained('teams')->onDelete('cascade');

    $table->dateTime('match_date');
    $table->string('venue');

    $table->enum('status', ['upcoming','live','completed'])->default('upcoming');

    $table->string('round')->nullable(); 
    // league / quarterfinal / semifinal / final

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_fixtures');
    }
};
