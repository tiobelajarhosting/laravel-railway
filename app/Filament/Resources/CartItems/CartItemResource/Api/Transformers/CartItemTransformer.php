<?php
namespace App\Filament\Resources\CartItems\CartItemResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\CartItem;

/**
 * @property CartItem $resource
 */
class CartItemTransformer extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        
        return [
            // Data cart item
            'id' => $this->id,
            'user_id' => $this->user_id,
            'menu_id' => $this->menu_id,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'total_price' => $this->total_price,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // relasi user
            'user' => $this->whenLoaded('user', [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]),

            // relasi menu - lengkap dengan semua field yang dibutuhkan frontend
            'menu' => $this->whenLoaded('menu', [
                'id' => $this->menu->id,
                'name' => $this->menu->name,
                'price' => $this->menu->price,
                'image' => $this->menu->image,
                'tag' => $this->menu->tag,
                'category_id' => $this->menu->category_id,
                'is_featured' => $this->menu->is_featured,
                'created_at' => $this->menu->created_at,
                'updated_at' => $this->menu->updated_at,
            ]),
        ];
    }
}