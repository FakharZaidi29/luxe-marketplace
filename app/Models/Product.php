<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id', 'category_id', 'name', 'slug',
        'description', 'price', 'stock', 'image', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function allImages(): array
    {
        $gallery = $this->images->pluck('path')->all();

        if ($this->image && !in_array($this->image, $gallery)) {
            array_unshift($gallery, $this->image);
        }

        return $gallery ?: ($this->image ? [$this->image] : []);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function isWishlistedBy(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return $this->wishlists->contains('user_id', $userId);
    }

    public function averageRating(): float
    {
        return round($this->reviews->where('is_approved', true)->avg('rating') ?? 0, 1);
    }

    public function reviewsCount(): int
    {
        return $this->reviews->where('is_approved', true)->count();
    }
}