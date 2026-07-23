<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuoteRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'whatsapp',
        'email',
        'company',
        'city',
        'category_id',
        'furniture_type',
        'budget',
        'quantity',
        'needed_date',
        'reference_file',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity'    => 'integer',
            'needed_date' => 'date',
        ];
    }

    // ==================== RELATIONSHIPS ====================

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // ==================== SCOPES ====================

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeContacted($query)
    {
        return $query->where('status', 'contacted');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // ==================== ACCESSORS ====================

    public function getReferenceFileUrlAttribute(): ?string
    {
        return $this->reference_file ? asset('storage/' . $this->reference_file) : null;
    }

    /**
     * Generate WhatsApp follow-up message for admin.
     */
    public function getWhatsappFollowUpUrlAttribute(): string
    {
        $message = "Halo {$this->name},\n\n";
        $message .= "Terima kasih atas Request Penawaran Anda.\n\n";
        $message .= "Detail Request:\n";
        $message .= "Kategori: " . ($this->category?->name ?? '-') . "\n";
        $message .= "Jenis: {$this->furniture_type}\n";
        $message .= "Budget: {$this->budget}\n";
        $message .= "Jumlah: {$this->quantity}\n\n";
        $message .= "Kami akan segera menghubungi Anda.\n";
        $message .= "Terima kasih.";

        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }
}
