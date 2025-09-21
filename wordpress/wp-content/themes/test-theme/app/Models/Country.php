<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Country Model
 * 
 * Represents a country in the sports application
 */
class Country extends Model
{
    protected $table = 'countries';
    
    protected $fillable = [
        'name',
        'code',
        'flag_url'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the competitions for this country
     */
    public function competitions()
    {
        return $this->hasMany(Competition::class);
    }

    /**
     * Get the teams for this country
     */
    public function teams()
    {
        return $this->hasMany(Team::class);
    }

    /**
     * Scope to get countries by code
     */
    public function scopeByCode($query, $code)
    {
        return $query->where('code', strtoupper($code));
    }

    /**
     * Get formatted flag image
     */
    public function getFlagImageAttribute()
    {
        if (!$this->flag_url) {
            return null;
        }

        return '<img src="' . esc_url($this->flag_url) . '" alt="' . esc_attr($this->name) . '" style="height: 20px; width: auto;" />';
    }

    /**
     * Get country statistics
     */
    public function getStatistics()
    {
        return [
            'teams_count' => $this->teams()->count(),
            'competitions_count' => $this->competitions()->count(),
        ];
    }
}