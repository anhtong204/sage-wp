<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Team Model
 * 
 * Represents a sports team
 */
class Team extends Model
{
    protected $table = 'teams';
    
    protected $fillable = [
        'name',
        'slug',
        'short_name',
        'country_id',
        'founded_year',
        'stadium',
        'logo_url',
        'website_url',
        'description',
        'is_active'
    ];

    protected $casts = [
        'founded_year' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the country that owns this team
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the home matches for this team
     */
    public function homeMatches()
    {
        return $this->hasMany(SportMatch::class, 'home_team_id');
    }

    /**
     * Get the away matches for this team
     */
    public function awayMatches()
    {
        return $this->hasMany(SportMatch::class, 'away_team_id');
    }

    /**
     * Get all matches for this team (home and away)
     */
    public function matches()
    {
        return $this->homeMatches()->union($this->awayMatches());
    }

    /**
     * Get the competitions this team participates in
     */
    public function competitions()
    {
        return $this->belongsToMany(Competition::class, 'team_competitions')
                    ->withPivot(['season', 'points', 'matches_played', 'wins', 'draws', 'losses', 'goals_for', 'goals_against', 'position'])
                    ->withTimestamps();
    }

    /**
     * Scope to get active teams
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get teams by country
     */
    public function scopeByCountry($query, $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    /**
     * Get formatted logo image
     */
    public function getLogoImageAttribute()
    {
        if (!$this->logo_url) {
            return null;
        }

        return '<img src="' . \esc_url($this->logo_url) . '" alt="' . \esc_attr($this->name) . '" style="height: 25px; width: auto;" />';
    }

    /**
     * Get team statistics
     */
    public function getStatistics($competitionId = null, $season = null)
    {
        $homeMatches = $this->homeMatches();
        $awayMatches = $this->awayMatches();

        if ($competitionId) {
            $homeMatches->where('competition_id', $competitionId);
            $awayMatches->where('competition_id', $competitionId);
        }

        $totalHomeMatches = $homeMatches->count();
        $totalAwayMatches = $awayMatches->count();
        $totalMatches = $totalHomeMatches + $totalAwayMatches;

        // Get finished matches for statistics
        $finishedHomeMatches = $homeMatches->where('status', 'finished')->get();
        $finishedAwayMatches = $awayMatches->where('status', 'finished')->get();

        $stats = [
            'matches_played' => $finishedHomeMatches->count() + $finishedAwayMatches->count(),
            'home_matches' => $totalHomeMatches,
            'away_matches' => $totalAwayMatches,
            'total_matches' => $totalMatches,
            'wins' => 0,
            'draws' => 0,
            'losses' => 0,
            'goals_for' => 0,
            'goals_against' => 0,
        ];

        // Calculate home match results
        foreach ($finishedHomeMatches as $match) {
            $stats['goals_for'] += $match->home_score ?? 0;
            $stats['goals_against'] += $match->away_score ?? 0;

            if (($match->home_score ?? 0) > ($match->away_score ?? 0)) {
                $stats['wins']++;
            } elseif (($match->home_score ?? 0) == ($match->away_score ?? 0)) {
                $stats['draws']++;
            } else {
                $stats['losses']++;
            }
        }

        // Calculate away match results
        foreach ($finishedAwayMatches as $match) {
            $stats['goals_for'] += $match->away_score ?? 0;
            $stats['goals_against'] += $match->home_score ?? 0;

            if (($match->away_score ?? 0) > ($match->home_score ?? 0)) {
                $stats['wins']++;
            } elseif (($match->away_score ?? 0) == ($match->home_score ?? 0)) {
                $stats['draws']++;
            } else {
                $stats['losses']++;
            }
        }

        $stats['goal_difference'] = $stats['goals_for'] - $stats['goals_against'];
        $stats['points'] = ($stats['wins'] * 3) + $stats['draws'];

        return $stats;
    }

    /**
     * Get recent form (last 5 matches)
     */
    public function getRecentForm($limit = 5)
    {
        $homeMatches = $this->homeMatches()
            ->where('status', 'finished')
            ->orderBy('match_date', 'desc')
            ->limit($limit)
            ->get();

        $awayMatches = $this->awayMatches()
            ->where('status', 'finished')
            ->orderBy('match_date', 'desc')
            ->limit($limit)
            ->get();

        $allMatches = $homeMatches->merge($awayMatches)
            ->sortByDesc('match_date')
            ->take($limit);

        $form = [];
        foreach ($allMatches as $match) {
            $isHome = $match->home_team_id == $this->id;
            $teamScore = $isHome ? $match->home_score : $match->away_score;
            $opponentScore = $isHome ? $match->away_score : $match->home_score;

            if ($teamScore > $opponentScore) {
                $form[] = 'W';
            } elseif ($teamScore == $opponentScore) {
                $form[] = 'D';
            } else {
                $form[] = 'L';
            }
        }

        return $form;
    }

    /**
     * Get upcoming matches
     */
    public function getUpcomingMatches($limit = 5)
    {
        $homeMatches = $this->homeMatches()
            ->whereIn('status', ['scheduled', 'live'])
            ->orderBy('match_date', 'asc')
            ->limit($limit)
            ->get();

        $awayMatches = $this->awayMatches()
            ->whereIn('status', ['scheduled', 'live'])
            ->orderBy('match_date', 'asc')
            ->limit($limit)
            ->get();

        return $homeMatches->merge($awayMatches)
            ->sortBy('match_date')
            ->take($limit);
    }
}