<?php
namespace App\Filament\Resources\Testimonials\TestimonialResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Testimonial;

/**
 * @property Testimonial $resource
 */
class TestimonialTransformer extends JsonResource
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
            'id'     => $this->id,
            'text'   => $this->text,
            'rating' => $this->rating,
            'user_id'=> $this->user_id,

            // tambahin relasi user
            'user'   => $this->whenLoaded('user', function () {
                return [
                    'id'    => $this->user->id,
                    'name'  => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),
        ];
    }
}
