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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_name', 50)->nullable();
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('set null');
            $table->integer('founded_year')->nullable();
            $table->string('stadium')->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->string('website_url', 500)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('short_name');
        });
        
        // Insert sample data
        DB::table('teams')->insert([
            [
                'name' => 'Manchester United',
                'slug' => 'manchester-united',
                'short_name' => 'MUN',
                'country_id' => DB::table('countries')->where('code', 'ENG')->value('id'),
                'founded_year' => 1878,
                'stadium' => 'Old Trafford',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Real Madrid',
                'slug' => 'real-madrid',
                'short_name' => 'RMA',
                'country_id' => DB::table('countries')->where('code', 'ESP')->value('id'),
                'founded_year' => 1902,
                'stadium' => 'Santiago Bernabéu',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Bayern Munich',
                'slug' => 'bayern-munich',
                'short_name' => 'BAY',
                'country_id' => DB::table('countries')->where('code', 'DEU')->value('id'),
                'founded_year' => 1900,
                'stadium' => 'Allianz Arena',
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
        Schema::dropIfExists('teams');
    }
};
