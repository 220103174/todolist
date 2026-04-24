<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',   // work | school | personal | idea
        'due_date',
        'status',     // pending | in_progress | completed
    ];

    protected $casts = [
        'due_date' => 'date',
    ];
}