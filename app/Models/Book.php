<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title', 'author', 'genre', 'price', 'original_price',
        'description', 'cover_color', 'cover_image',
        'rating', 'sold', 'stock', 'is_active'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getDiscountAttribute(): int
    {
        if (!$this->original_price) return 0;
        return round((1 - $this->price / $this->original_price) * 100);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}