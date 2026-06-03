<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title', 'category', 'excerpt', 'content',
        'cover_color', 'cover_image', 'author', 'is_published'
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}