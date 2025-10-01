<?php

namespace App\Filament\Resources\Footers\FooterResource\Api\Handlers;

use App\Filament\Resources\SettingResource;
use App\Filament\Resources\Footers\FooterResource;
use Rupadana\ApiService\Http\Handlers;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Http\Request;
use App\Filament\Resources\Footers\FooterResource\Api\Transformers\FooterTransformer;

class DetailHandler extends Handlers
{
    public static string | null $uri = '/{id}';
    public static string | null $resource = FooterResource::class;
public static bool $public = true;

    /**
     * Show Footer
     *
     * @param Request $request
     * @return FooterTransformer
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

        return new FooterTransformer($query);
    }
}
