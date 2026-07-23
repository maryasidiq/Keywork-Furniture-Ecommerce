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
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // Nama Proyek
            $table->string('slug')->unique();
            $table->string('category')->nullable();       // Kategori proyek
            $table->string('location')->nullable();       // Lokasi
            $table->year('year')->nullable();              // Tahun proyek
            $table->string('client')->nullable();          // Nama klien
            $table->string('thumbnail')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('status')->default(true);
            $table->integer('order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
