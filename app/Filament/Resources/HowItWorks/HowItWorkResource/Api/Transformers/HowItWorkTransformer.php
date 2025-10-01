<?php
namespace App\Filament\Resources\HowItWorks\HowItWorkResource\Api\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\HowItWork;

/**
 * @property HowItWork $resource
 */
class HowItWorkTransformer extends JsonResource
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
