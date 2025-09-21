<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add the check constraint to ensure home_team_id != away_team_id
        DB::statement('ALTER TABLE wpsn_matches ADD CONSTRAINT matches_different_teams_check CHECK (home_team_id != away_team_id)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the check constraint
        DB::statement('ALTER TABLE wpsn_matches DROP CONSTRAINT IF EXISTS matches_different_teams_check');
    }
};