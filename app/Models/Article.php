<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    /**
     * The source attribute for slug generation.
     */
    protected string $slugSource = 'title';

    protected $fillable = [
        'article_category_id',
        'title',
        'slug',
        'thumbnail',
        'content',
        'author',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status'       => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    // ==================== RELATIONSHIPS ====================

    public function articleCategory(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag')
                    ->withTimestamps();
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopePublished($query)
    {
        return $query->active()
                     ->where(function ($q) {
                         $q->whereNull('published_at')
                           ->orWhere('published_at', '<=', now());
                     });
    }

    public function scopeLatestPublished($query)
    {
        return $query->published()
                     ->orderByDesc('published_at')
                     ->orderByDesc('created_at');
    }

    // ==================== ACCESSORS ====================

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    /**
     * Get excerpt from content (first 160 chars).
     */
    public function getExcerptAttribute(): string
    {
        return \Illuminate\Support\Str::limit(strip_tags($this->content), 160);
    }
}
