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
        Schema::create('players', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('team_id'); // relation with team
        $table->string('name');
        $table->string('image')->nullable();
        $table->text('description')->nullable();
        $table->integer('age');
        $table->timestamps();

        $table->foreign('team_id')->references('id')->on('teams')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
