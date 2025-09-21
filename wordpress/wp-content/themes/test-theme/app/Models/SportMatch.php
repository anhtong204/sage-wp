<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * SportMatch Model
 * 
 * Represents a sports match/fixture
 */
class SportMatch extends Model
{
    protected $table = 'matches';
    
    protected $fillable = [
        'competition_id',
        'home_team_id',
        'away_team_id',
        'match_date',
        'venue',
        'round',
        'status',
        'home_score',
        'away_score',
        'home_score_halftime',
        'away_score_halftime',
        'referee',
        'attendance',
        'weather',
        'notes'
    ];

    protected $casts = [
        'match_date' => 'datetime',
        'home_score' => 'integer',
        'away_score' => 'integer',
        'home_score_halftime' => 'integer',
        'away_score_halftime' => 'integer',
        'attendance' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the competition this match belongs to
     */
    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    /**
     * Get the home team
     */
    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    /**
     * Get the away team
     */
    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    /**
     * Scope to get matches by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get live matches
     */
    public function scopeLive($query)
    {
        return $query->whereIn('status', ['live', 'halftime']);
    }

    /**
     * Scope to get finished matches
     */
    public function scopeFinished($query)
    {
        return $query->where('status', 'finished');
    }

    /**
     * Scope to get scheduled matches
     */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /**
     * Scope to get matches by competition
     */
    public function scopeByCompetition($query, $competitionId)
    {
        return $query->where('competition_id', $competitionId);
    }

    /**
     * Scope to get matches by team (home or away)
     */
    public function scopeByTeam($query, $teamId)
    {
        return $query->where(function ($q) use ($teamId) {
            $q->where('home_team_id', $teamId)
              ->orWhere('away_team_id', $teamId);
        });
    }

    /**
     * Scope to get upcoming matches
     */
    public function scopeUpcoming($query)
    {
        return $query->where('match_date', '>', now())
                    ->whereIn('status', ['scheduled']);
    }

    /**
     * Scope to get recent matches
     */
    public function scopeRecent($query, $days = 7)
    {
        return $query->where('match_date', '>=', now()->subDays($days))
                    ->where('match_date', '<=', now())
                    ->where('status', 'finished');
    }

    /**
     * Get the match result (W/D/L from home team perspective)
     */
    public function getResultAttribute()
    {
        if ($this->status !== 'finished' || $this->home_score === null || $this->away_score === null) {
            return null;
        }

        if ($this->home_score > $this->away_score) {
            return 'W';
        } elseif ($this->home_score == $this->away_score) {
            return 'D';
        } else {
            return 'L';
        }
    }

    /**
     * Get the score display
     */
    public function getScoreDisplayAttribute()
    {
        if ($this->home_score === null || $this->away_score === null) {
            return 'vs';
        }

        return $this->home_score . ' - ' . $this->away_score;
    }

    /**
     * Get formatted match date
     */
    public function getFormattedDateAttribute()
    {
        return $this->match_date ? $this->match_date->format('M j, Y \a\t H:i') : '';
    }

    /**
     * Get match status display
     */
    public function getStatusDisplayAttribute()
    {
        $statuses = [
            'scheduled' => 'Scheduled',
            'live' => 'LIVE',
            'halftime' => 'Half Time',
            'finished' => 'Finished',
            'postponed' => 'Postponed',
            'cancelled' => 'Cancelled'
        ];

        return $statuses[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Check if match is live
     */
    public function isLive()
    {
        return in_array($this->status, ['live', 'halftime']);
    }

    /**
     * Check if match is finished
     */
    public function isFinished()
    {
        return $this->status === 'finished';
    }

    /**
     * Check if match is scheduled
     */
    public function isScheduled()
    {
        return $this->status === 'scheduled';
    }

    /**
     * Get the winner of the match
     */
    public function getWinner()
    {
        if (!$this->isFinished() || $this->home_score === null || $this->away_score === null) {
            return null;
        }

        if ($this->home_score > $this->away_score) {
            return $this->homeTeam;
        } elseif ($this->away_score > $this->home_score) {
            return $this->awayTeam;
        }

        return null; // Draw
    }

    /**
     * Check if the match was a draw
     */
    public function isDraw()
    {
        return $this->isFinished() && 
               $this->home_score !== null && 
               $this->away_score !== null && 
               $this->home_score == $this->away_score;
    }

    /**
     * Get match statistics
     */
    public function getStatistics()
    {
        $stats = [
            'total_goals' => ($this->home_score ?? 0) + ($this->away_score ?? 0),
            'goal_difference' => abs(($this->home_score ?? 0) - ($this->away_score ?? 0)),
            'is_high_scoring' => (($this->home_score ?? 0) + ($this->away_score ?? 0)) > 2,
            'home_advantage' => ($this->home_score ?? 0) > ($this->away_score ?? 0),
        ];

        if ($this->home_score_halftime !== null && $this->away_score_halftime !== null) {
            $stats['first_half_goals'] = $this->home_score_halftime + $this->away_score_halftime;
            $stats['second_half_goals'] = $stats['total_goals'] - $stats['first_half_goals'];
        }

        return $stats;
    }

    /**
     * Get the venue display with stadium fallback
     */
    public function getVenueDisplayAttribute()
    {
        if ($this->venue) {
            return $this->venue;
        }

        // Fallback to home team's stadium
        if ($this->homeTeam && $this->homeTeam->stadium) {
            return $this->homeTeam->stadium;
        }

        return 'TBD';
    }
}