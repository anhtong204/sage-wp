<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Competition Model
 * 
 * Represents a competition/tournament in the sports application
 */
class Competition extends Model
{
    protected $table = 'competitions';
    
    protected $fillable = [
        'name',
        'slug',
        'description',
        'country_id',
        'type',
        'season',
        'start_date',
        'end_date',
        'logo_url',
        'is_active'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the country that owns this competition
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the matches for this competition
     */
    public function matches()
    {
        return $this->hasMany(SportMatch::class);
    }

    /**
     * Get the teams participating in this competition
     */
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'team_competitions')
                    ->withPivot(['season', 'points', 'matches_played', 'wins', 'draws', 'losses', 'goals_for', 'goals_against', 'position'])
                    ->withTimestamps();
    }

    /**
     * Scope to get active competitions
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get competitions by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get competitions by season
     */
    public function scopeBySeason($query, $season)
    {
        return $query->where('season', $season);
    }

    /**
     * Get formatted logo image
     */
    public function getLogoImageAttribute()
    {
        if (!$this->logo_url) {
            return null;
        }

        return '<img src="' . \esc_url($this->logo_url) . '" alt="' . \esc_attr($this->name) . '" style="height: 30px; width: auto;" />';
    }

    /**
     * Get competition statistics
     */
    public function getStatistics()
    {
        $matches = $this->matches();
        
        return [
            'total_matches' => $matches->count(),
            'completed_matches' => $matches->where('status', 'finished')->count(),
            'scheduled_matches' => $matches->where('status', 'scheduled')->count(),
            'live_matches' => $matches->where('status', 'live')->count(),
            'teams_count' => $this->teams()->count(),
        ];
    }

    /**
     * Get the current standings for this competition
     */
    public function getStandings($season = null)
    {
        $query = $this->teams();
        
        if ($season) {
            $query->wherePivot('season', $season);
        }
        
        return $query->orderByPivot('points', 'desc')
                    ->orderByPivot('goal_difference', 'desc')
                    ->orderByPivot('goals_for', 'desc')
                    ->get();
    }

    /**
     * Check if competition is currently active
     */
    public function isCurrentlyActive()
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        
        if ($this->start_date && $this->end_date) {
            return $now->between($this->start_date, $this->end_date);
        }
        
        return true;
    }
}