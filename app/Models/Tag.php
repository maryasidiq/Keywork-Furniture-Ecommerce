<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'name',
        'slug',
    ];

    // ==================== RELATIONSHIPS ====================

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_tag')
                    ->withTimestamps();
    }
}
