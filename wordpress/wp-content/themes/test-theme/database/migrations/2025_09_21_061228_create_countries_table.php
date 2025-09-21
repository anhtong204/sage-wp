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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 3)->unique()->comment('ISO 3166-1 alpha-3 country code');
            $table->string('flag_url', 500)->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('name');
        });
        
        // Insert sample data
        DB::table('countries')->insert([
            ['name' => 'England', 'code' => 'ENG', 'flag_url' => 'https://flagcdn.com/w320/gb-eng.png', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Spain', 'code' => 'ESP', 'flag_url' => 'https://flagcdn.com/w320/es.png', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Germany', 'code' => 'DEU', 'flag_url' => 'https://flagcdn.com/w320/de.png', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'France', 'code' => 'FRA', 'flag_url' => 'https://flagcdn.com/w320/fr.png', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Italy', 'code' => 'ITA', 'flag_url' => 'https://flagcdn.com/w320/it.png', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Brazil', 'code' => 'BRA', 'flag_url' => 'https://flagcdn.com/w320/br.png', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Argentina', 'code' => 'ARG', 'flag_url' => 'https://flagcdn.com/w320/ar.png', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Netherlands', 'code' => 'NLD', 'flag_url' => 'https://flagcdn.com/w320/nl.png', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
