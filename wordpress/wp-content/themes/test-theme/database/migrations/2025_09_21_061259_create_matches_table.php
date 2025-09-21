<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained('competitions')->onDelete('cascade');
            $table->foreignId('home_team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('away_team_id')->constrained('teams')->onDelete('cascade');
            $table->dateTime('match_date');
            $table->string('venue')->nullable();
            $table->string('round', 100)->nullable()->comment('e.g., Matchday 15, Quarter Final');
            $table->enum('status', ['scheduled', 'live', 'halftime', 'finished', 'postponed', 'cancelled'])->default('scheduled');
            $table->integer('home_score')->nullable();
            $table->integer('away_score')->nullable();
            $table->integer('home_score_halftime')->nullable();
            $table->integer('away_score_halftime')->nullable();
            $table->string('referee')->nullable();
            $table->integer('attendance')->nullable();
            $table->string('weather')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('match_date');
            $table->index('status');
            $table->index('round');
        });
        
        // Insert sample data
        DB::table('matches')->insert([
            [
                'competition_id' => DB::table('competitions')->where('slug', 'premier-league')->value('id'),
                'home_team_id' => DB::table('teams')->where('slug', 'manchester-united')->value('id'),
                'away_team_id' => DB::table('teams')->where('slug', 'real-madrid')->value('id'), // Just for demo
                'match_date' => '2024-01-15 16:30:00',
                'venue' => 'Old Trafford',
                'round' => 'Matchday 21',
                'status' => 'finished',
                'home_score' => 2,
                'away_score' => 1,
                'home_score_halftime' => 1,
                'away_score_halftime' => 0,
                'referee' => 'Michael Oliver',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};