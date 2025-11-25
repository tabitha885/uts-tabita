<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SettingSeo extends Model
{
    use HasFactory;

   
    protected $table = 'setting_seo'; // Memberi tahu Laravel nama tabel yang benar (singular)

    protected $fillable = [
        'meta_title', 
        'meta_description', 
        'meta_keywords', 
        'robots'
    ];
}
