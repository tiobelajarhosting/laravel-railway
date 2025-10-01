<?php

namespace App\Filament\Resources\Testimonials\TestimonialResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\Testimonials\TestimonialResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\Testimonials\TestimonialResource\Api\Transformers\TestimonialTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = TestimonialResource::class;
public static bool $public = true;

    /**
     * Show Testimonial
     *
     * @param Request $request
     * @return TestimonialTransformer
     */
    public function handler(Request $request)
    {
        $id = $request->route('id');
        
        $query = static::getEloquentQuery();

        $query = QueryBuilder::for(
            $query->where(static::getKeyName(), $id)
        )
            ->first();

        if (!$query) return static::sendNotFoundResponse();

        return new TestimonialTransformer($query);
    }
}
