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
        Schema::create('balls', function (Blueprint $table) {
            $table->id();

            // ✅ Correct FK
            $table->foreignId('match_fixture_id')
                  ->constrained('match_fixtures')
                  ->onDelete('cascade');

            // ✅ innings support (important)
            $table->integer('innings')->default(1);

            // ✅ over + ball tracking
            $table->integer('over')->default(0);
            $table->integer('ball')->default(0);

            // ✅ use IDs (NOT names)
            $table->foreignId('batsman_id')->nullable();
            $table->foreignId('bowler_id')->nullable();

            // ✅ scoring
            $table->integer('runs')->default(0);
            $table->boolean('is_wicket')->default(false);

            // ✅ extras
            $table->string('extra_type')->nullable(); // wide, no_ball
            $table->integer('extra_runs')->default(0);

            // ✅ commentary
            $table->text('commentary')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('balls');
    }
};
