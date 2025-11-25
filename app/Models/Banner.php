<?php
// app/Models/Banner.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Banner extends Model
{
    use HasFactory, HasUuids;
    
    // 👇 BARIS PENTING UNTUK UUID
    protected $keyType = 'string';
    public $incrementing = false;
    
    protected $fillable = [
        'title', 'subtitle', 'position', 'url', 'image_path', 'start_time', 'end_time', 'is_active'
    ];
}