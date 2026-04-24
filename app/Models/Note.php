<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar Laravel mengizinkan pengisian data
    protected $fillable = [
        'user_id', 
        'title', 
        'content', 
        'category', 
        'color', 
        'is_pinned'
    ];
}