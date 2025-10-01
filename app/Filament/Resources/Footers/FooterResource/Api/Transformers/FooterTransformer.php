<?php
namespace App\Filament\Resources\Footers\FooterResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Footer;

/**
 * @property Footer $resource
 */
class FooterTransformer extends JsonResource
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
