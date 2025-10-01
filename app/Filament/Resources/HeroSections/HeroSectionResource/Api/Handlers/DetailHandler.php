<?php

namespace App\Filament\Resources\HeroSections\HeroSectionResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\HeroSections\HeroSectionResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\HeroSections\HeroSectionResource\Api\Transformers\HeroSectionTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = HeroSectionResource::class;
public static bool $public = true;

    /**
     * Show HeroSection
     *
     * @param Request $request
     * @return HeroSectionTransformer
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

        return new HeroSectionTransformer($query);
    }
}
