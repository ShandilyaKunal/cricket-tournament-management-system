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
        Schema::create('scores', function (Blueprint $table) {
    $table->id();

    $table->foreignId('match_fixture_id')->constrained()->onDelete('cascade');

    $table->integer('team1_runs')->default(0);
    $table->integer('team1_wickets')->default(0);
    $table->float('team1_overs')->default(0);

    $table->integer('team2_runs')->default(0);
    $table->integer('team2_wickets')->default(0);
    $table->float('team2_overs')->default(0);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
