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
        Schema::create('banners', function (Blueprint $table) {
            $table->uuid('id')->primary(); // Menggunakan UUID sesuai arahan
            $table->string('title', 150);
            $table->string('subtitle', 255)->nullable();
    
    // Kolom untuk Posisi Banner
            $table->enum('position', ['pop_up', 'side_bar_left', 'side_bar_right', 'top_header', 'footer']); 
    
    // Kolom untuk Link & Gambar
            $table->string('url')->nullable();
            $table->string('image_path')->nullable(); 
    
    // Kolom untuk Jadwal Tayang
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
    
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
