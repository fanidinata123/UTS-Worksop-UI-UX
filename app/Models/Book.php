<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class Book extends Model
{
    protected $fillable = [
        'title', 'author', 'genre', 'price', 'original_price',
        'description', 'detail', 'cover_color', 'cover_image',
        'rating', 'sold', 'stock', 'is_active'
    ];

    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            if (str_starts_with($this->cover_image, 'http')) {
                return $this->cover_image;
            }
            return asset('storage/' . $this->cover_image);
        }
        $cacheKey = 'book_cover_' . $this->id;
        return Cache::remember($cacheKey, 60 * 60 * 24 * 7, function () {
            try {
                $query    = urlencode('"' . $this->title . '" ' . $this->author);
                $url      = "https://www.googleapis.com/books/v1/volumes?q={$query}&maxResults=1&fields=items(volumeInfo/imageLinks)";
                $response = Http::timeout(5)->get($url);
                if ($response->ok()) {
                    $data  = $response->json();
                    $thumb = $data['items'][0]['volumeInfo']['imageLinks']['thumbnail'] ?? null;
                    if ($thumb) {
                        $thumb = str_replace('http://', 'https://', $thumb);
                        $thumb = str_replace('zoom=1', 'zoom=3', $thumb);
                        return $thumb;
                    }
                }
            } catch (\Exception $e) {}
            return '';
        });
    }

    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function reviews()    { return $this->hasMany(Review::class); }

    public function getDiscountAttribute(): int
    {
        if (!$this->original_price) return 0;
        return round((1 - $this->price / $this->original_price) * 100);
    }

    public function scopeActive($query) { return $query->where('is_active', true); }
}