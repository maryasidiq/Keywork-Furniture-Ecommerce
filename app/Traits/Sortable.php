<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Trait Sortable
 *
 * Provides ordering scope and default sort behavior for models with 'order' column.
 *
 * Usage:
 *   use Sortable;
 *   // Then: Model::sorted()->get();
 */
trait Sortable
{
    /**
     * Scope: order by the 'order' column ascending.
     */
    public function scopeSorted(Builder $query): Builder
    {
        return $query->orderBy('order', 'asc');
    }
}
