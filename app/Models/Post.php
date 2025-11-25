<?php
// app/Models/Post.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;

    // Tambahkan Mass Assignment
    protected $fillable = [
        'category_id', 'title', 'slug', 'content', 'featured_image',
        'meta_title', 'meta_description', 'meta_keywords',
        'is_published', 'published_at', 'created_by', 'updated_by'
    ];

    // Relasi ke Category Blog
    public function category(): BelongsTo
    {
        return $this->belongsTo(CategoryBlog::class);
    }

    // Relasi ke User (Creator)
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}