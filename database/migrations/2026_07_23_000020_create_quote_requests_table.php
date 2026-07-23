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
        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('whatsapp');
            $table->string('email')->nullable();
            $table->string('company')->nullable();        // Nama Perusahaan
            $table->string('city');                        // Kota

            // Product details
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('furniture_type');              // Jenis Furniture
            $table->string('budget');                      // Estimasi Budget (range)
            $table->integer('quantity')->default(1);       // Jumlah
            $table->date('needed_date')->nullable();       // Tanggal Dibutuhkan

            // Files
            $table->string('reference_file')->nullable();  // Upload Referensi

            $table->text('notes')->nullable();             // Catatan
            $table->string('status')->default('new');      // new, contacted, in_progress, completed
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
        Schema::dropIfExists('quote_requests');
    }
};
