<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Testimonial;
use App\Models\Order;
use App\Models\cartItems;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Relasi: User bisa punya banyak testimonial.
     */
    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

public function cartItems()
{
    return $this->hasMany(CartItem::class);
}
    /**
     * Relasi: User bisa punya banyak order.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
