<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scholar extends Model
{
    protected $fillable = [
        'name',
        'arabic_name',
        'birth_ah',
        'death_ah',
        'madhab',
        'biography',
        'early_life',
        'trials',
        'slug',
    ];

    protected function casts(): array
    {
        return [
            'birth_ah' => 'integer',
            'death_ah' => 'integer',
        ];
    }

    public function getMadhabLabelAttribute(): string
    {
        return match ($this->madhab) {
            'hanafi' => 'Hanafi',
            'maliki' => 'Maliki',
            'shafi_i' => "Shafi'i",
            'hanbali' => 'Hanbali',
            default => ucfirst((string) $this->madhab),
        };
    }

    // Relations
    public function teachings(): HasMany
    {
        return $this->hasMany(ScholarTeaching::class)->orderBy('order_index')->orderBy('id');
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(ScholarQuote::class)->orderBy('id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(ScholarStudent::class)->orderBy('id');
    }

    public function works(): HasMany
    {
        return $this->hasMany(ScholarWork::class)->orderBy('id');
    }

    // Accessors
    public function getPeriodAttribute(): string
    {
        return "{$this->birth_ah}–{$this->death_ah} AH";
    }

    // Scope
    public function scopeByMadhab($query, string $madhab)
    {
        return $query->where('madhab', $madhab);
    }

    public function sources(): HasMany
    {
        return $this->hasMany(ScholarSource::class)->orderBy('id');
    }

    public function claimChecks(): HasMany
    {
        return $this->hasMany(ScholarClaimCheck::class)->orderBy('id');
    }
}
