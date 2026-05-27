<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'description',
        'price',
        'stock',
        'category_id',
        'image',
    ];

    /**
     * Get the category of the book.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Check if the book is in stock.
     */
    public function isAvailable(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Get the availability status string.
     */
    public function getAvailabilityStatusAttribute(): string
    {
        return $this->stock > 0 ? 'In Stock' : 'Out of Stock';
    }
}
