<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'image',
        'category',
        'description',
        'content',
        'ingredients',
        'steps',
        'cooking_time',
        'difficulty',
        'servings',
    ];

    protected $casts = [
        'cooking_time' => 'integer',
        'servings' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
