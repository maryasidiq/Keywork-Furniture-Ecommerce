<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('interior_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('whatsapp');
            $table->string('email')->nullable();
            $table->string('city');                        // Kota

            // Interior details
            $table->string('room_type');                   // Jenis Ruangan
            $table->string('room_size');                   // Luas Ruangan
            $table->string('interior_style');              // Gaya Interior
            $table->string('budget');                      // Budget (range)

            // Files
            $table->json('photos')->nullable();            // Upload Foto (max 3, stored as JSON array)

            $table->text('notes')->nullable();             // Catatan
            $table->string('status')->default('new');      // new, contacted, scheduled, completed
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interior_consultations');
    }
};
