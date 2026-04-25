<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Task; // penting

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    // relasi ke tasks
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}