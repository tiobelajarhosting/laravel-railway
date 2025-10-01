<?php
namespace App\Filament\Resources\HeroSections\HeroSectionResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\HeroSection;

/**
 * @property HeroSection $resource
 */
class HeroSectionTransformer extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return $this->resource->toArray();
    }
}
