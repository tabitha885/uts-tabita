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

        // ... di dalam method 'up()'
       Schema::create('posts', function (Blueprint $table) {
        
    $table->id();
    $table->foreignId('category_id')->constrained('category_blog')->onDelete('cascade'); // FK ke Category
    $table->string('title', 255);
    $table->string('slug', 255)->unique();
    $table->longText('content');
    $table->string('featured_image', 255)->nullable();

    // Kolom SEO
    $table->string('meta_title', 150)->nullable();
    $table->string('meta_description', 255)->nullable();
    $table->string('meta_keywords', 255)->nullable();

    $table->boolean('is_published')->default(false);
    $table->dateTime('published_at')->nullable();

    // FK ke Users (Siapa yang membuat/mengedit)
    $table->foreignId('created_by')->constrained('users');
    $table->foreignId('updated_by')->constrained('users')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
