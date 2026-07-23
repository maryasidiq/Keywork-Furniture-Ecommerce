<?php

namespace App\Models;

use App\Traits\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, HasSlug, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'sku',
        'category_id',
        'material_id',
        'price',
        'promo_price',
        'short_description',
        'description',
        'specifications',
        'dimensions',
        'weight',
        'thumbnail',
        'status',
        'is_featured',
        'is_best_seller',
    ];

    protected function casts(): array
    {
        return [
            'price'          => 'decimal:2',
            'promo_price'    => 'decimal:2',
            'specifications' => 'array',
            'weight'         => 'decimal:2',
            'status'         => 'boolean',
            'is_featured'    => 'boolean',
            'is_best_seller' => 'boolean',
        ];
    }

    // ==================== RELATIONSHIPS ====================

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function colors(): BelongsToMany
    {
        return $this->belongsToMany(Color::class, 'product_colors')
                    ->withTimestamps();
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeBestSeller($query)
    {
        return $query->where('is_best_seller', true);
    }

    public function scopeOnPromo($query)
    {
        return $query->whereNotNull('promo_price')
                     ->where('promo_price', '>', 0);
    }

    // ==================== ACCESSORS ====================

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : null;
    }

    /**
     * Get the effective price (promo price if available, otherwise regular price).
     */
    public function getEffectivePriceAttribute(): float
    {
        return ($this->promo_price && $this->promo_price > 0)
            ? (float) $this->promo_price
            : (float) $this->price;
    }

    /**
     * Check if product is currently on promo.
     */
    public function getIsOnPromoAttribute(): bool
    {
        return $this->promo_price && $this->promo_price > 0;
    }

    /**
     * Get formatted price in Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Get formatted promo price in Rupiah.
     */
    public function getFormattedPromoPriceAttribute(): ?string
    {
        if (! $this->is_on_promo) {
            return null;
        }

        return 'Rp ' . number_format($this->promo_price, 0, ',', '.');
    }

    /**
     * Generate WhatsApp order message for this product.
     */
    public function getWhatsappMessageAttribute(): string
    {
        $message = "Halo Admin,\n\n";
        $message .= "Saya tertarik dengan produk berikut:\n\n";
        $message .= "Produk: {$this->name}\n";
        $message .= "SKU: {$this->sku}\n";
        $message .= "Harga: {$this->formatted_price}\n";
        $message .= "Link: " . url("/produk/{$this->slug}") . "\n\n";
        $message .= "Mohon informasi lebih lanjut.\n\n";
        $message .= "Terima kasih.";

        return $message;
    }
}
