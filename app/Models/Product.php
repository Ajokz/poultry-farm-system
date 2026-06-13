<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'category', 'bird_type', 'age_category',
        'price', 'stock_quantity', 'unit', 'image', 'is_available', 'specifications'
    ];

    protected $casts = [
        'specifications' => 'array',
        'is_available' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('stock_quantity', '>', 0);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function getFormattedPriceAttribute()
    {
        return 'N' . number_format($this->price, 2);
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock_quantity <= 0) return 'Out of Stock';
        if ($this->stock_quantity <= 10) return 'Low Stock';
        return 'In Stock';
    }
}