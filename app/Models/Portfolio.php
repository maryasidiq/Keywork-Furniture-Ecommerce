<?php

namespace App\Models;

use App\Traits\HasSlug;
use App\Traits\Sortable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portfolio extends Model
{
    use HasFactory, HasSlug, SoftDeletes, Sortable;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'location',
        'year',
        'client',
        'thumbnail',
        'description',
        'status',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'year'   => 'integer',
            'status' => 'boolean',
            'order'  => 'integer',
        ];
    }

    // ==================== RELATIONSHIPS ====================

    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class)->orderBy('order');
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    // ==================== ACCESSORS ====================

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }
}
