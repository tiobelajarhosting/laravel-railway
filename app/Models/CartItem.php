<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::saving(function ($cartItem) {
            $cartItem->total_price = $cartItem->quantity * $cartItem->price;
        });
    }

    // Mass assignment
    protected $fillable = [
        'user_id',
        'menu_id',
        'quantity',
        'price',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Menu
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
