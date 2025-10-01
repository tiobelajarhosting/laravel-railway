<?php

namespace App\Filament\Resources\HowItWorks\HowItWorkResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\HowItWorks\HowItWorkResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\HowItWorks\HowItWorkResource\Api\Transformers\HowItWorkTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = HowItWorkResource::class;
public static bool $public = true;

    /**
     * Show HowItWork
     *
     * @param Request $request
     * @return HowItWorkTransformer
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

        return new HowItWorkTransformer($query);
    }
}
