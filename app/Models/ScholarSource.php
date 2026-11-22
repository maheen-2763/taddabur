<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarSource extends Model
{
    protected $fillable = ['scholar_id', 'title', 'author', 'details', 'status'];

    public function scholar(): BelongsTo
    {
        return $this->belongsTo(Scholar::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'reviewed' ? 'Reviewed' : 'Pending review';
    }
}
