<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InteriorConsultation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'whatsapp',
        'email',
        'city',
        'room_type',
        'room_size',
        'interior_style',
        'budget',
        'photos',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'photos' => 'array',
        ];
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

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // ==================== ACCESSORS ====================

    /**
     * Get photo URLs from the stored paths.
     */
    public function getPhotoUrlsAttribute(): array
    {
        if (! $this->photos || ! is_array($this->photos)) {
            return [];
        }

        return array_map(fn ($path) => asset('storage/' . $path), $this->photos);
    }

    /**
     * Generate WhatsApp follow-up message for admin.
     */
    public function getWhatsappFollowUpUrlAttribute(): string
    {
        $message = "Halo {$this->name},\n\n";
        $message .= "Terima kasih atas permintaan Konsultasi Interior Anda.\n\n";
        $message .= "Detail Konsultasi:\n";
        $message .= "Jenis Ruangan: {$this->room_type}\n";
        $message .= "Luas: {$this->room_size}\n";
        $message .= "Gaya: {$this->interior_style}\n";
        $message .= "Budget: {$this->budget}\n\n";
        $message .= "Kami akan segera menjadwalkan konsultasi.\n";
        $message .= "Terima kasih.";

        $phone = preg_replace('/[^0-9]/', '', $this->whatsapp);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
    }
}
