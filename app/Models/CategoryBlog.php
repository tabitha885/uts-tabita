<?php
// app/Models/CategoryBlog.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryBlog extends Model
{
    use HasFactory;

    protected $table = 'category_blog'; // Memberi tahu Laravel nama tabel yang benar (singular)

    // ... (Jangan lupa tambahkan $fillable jika belum)
    protected $fillable = ['name', 'description', 'is_active']; 
}