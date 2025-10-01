<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\cartItems;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'image',
        'tag',
        'category_id',
        'is_featured',
    ];

    /**
     * Relasi: Satu menu milik satu kategori.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi: Satu menu bisa ada di banyak order items.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems()
{
    return $this->hasMany(CartItem::class);
}
}
