<?php

namespace App\Traits;

use Illuminate\Support\Str;

/**
 * Trait HasSlug
 *
 * Automatically generates a unique slug from the specified source attribute.
 * Default source is 'name', can be overridden by defining $slugSource on the model.
 *
 * Usage:
 *   use HasSlug;
 *   protected string $slugSource = 'title'; // optional, defaults to 'name'
 */
trait HasSlug
{
    /**
     * Boot the HasSlug trait.
     */
    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $source = $model->getSlugSource();
                $model->slug = $model->generateUniqueSlug($model->{$source});
            }
        });

        static::updating(function ($model) {
            $source = $model->getSlugSource();
            if ($model->isDirty($source) && ! $model->isDirty('slug')) {
                $model->slug = $model->generateUniqueSlug($model->{$source});
            }
        });
    }

    /**
     * Get the slug source attribute name.
     */
    public function getSlugSource(): string
    {
        return property_exists($this, 'slugSource') ? $this->slugSource : 'name';
    }

    /**
     * Generate a unique slug.
     */
    protected function generateUniqueSlug(string $value): string
    {
        $slug = Str::slug($value);
        $originalSlug = $slug;
        $counter = 1;

        $query = static::query();

        // Use withTrashed if the model uses SoftDeletes
        if (method_exists($this, 'trashed')) {
            $query = static::withTrashed();
        }

        while ($query->where('slug', $slug)->where('id', '!=', $this->id ?? 0)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;

            // Re-create query for next iteration
            $query = method_exists($this, 'trashed') ? static::withTrashed() : static::query();
        }

        return $slug;
    }
}
