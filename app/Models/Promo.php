<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'image',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date'   => 'date',
            'status'     => 'boolean',
        ];
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope: only promos that are currently running.
     */
    public function scopeRunning($query)
    {
        return $query->active()
                     ->where(function ($q) {
                         $q->whereNull('start_date')
                           ->orWhere('start_date', '<=', now());
                     })
                     ->where(function ($q) {
                         $q->whereNull('end_date')
                           ->orWhere('end_date', '>=', now());
                     });
    }

    // ==================== ACCESSORS ====================

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /**
     * Check if the promo is currently active based on dates.
     */
    public function getIsRunningAttribute(): bool
    {
        $now = now();

        $afterStart = ! $this->start_date || $this->start_date->lte($now);
        $beforeEnd = ! $this->end_date || $this->end_date->gte($now);

        return $this->status && $afterStart && $beforeEnd;
    }
}
