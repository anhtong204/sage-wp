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
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('set null');
            $table->enum('type', ['league', 'cup', 'international'])->default('league');
            $table->string('season', 20)->nullable()->comment('e.g., 2023-24');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Indexes
            $table->index('type');
            $table->index('season');
        });
        
        // Insert sample data
        DB::table('competitions')->insert([
            [
                'name' => 'Premier League',
                'slug' => 'premier-league',
                'description' => 'English Premier League',
                'country_id' => DB::table('countries')->where('code', 'ENG')->value('id'),
                'type' => 'league',
                'season' => '2023-24',
                'start_date' => '2023-08-12',
                'end_date' => '2024-05-19',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'La Liga',
                'slug' => 'la-liga',
                'description' => 'Spanish First Division',
                'country_id' => DB::table('countries')->where('code', 'ESP')->value('id'),
                'type' => 'league',
                'season' => '2023-24',
                'start_date' => '2023-08-11',
                'end_date' => '2024-05-26',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Champions League',
                'slug' => 'champions-league',
                'description' => 'UEFA Champions League',
                'country_id' => null,
                'type' => 'international',
                'season' => '2023-24',
                'start_date' => '2023-09-19',
                'end_date' => '2024-06-01',
                'is_active' => true,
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
        Schema::dropIfExists('competitions');
    }
};
