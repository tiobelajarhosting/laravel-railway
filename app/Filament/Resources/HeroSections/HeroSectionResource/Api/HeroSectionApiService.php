<?php
namespace App\Filament\Resources\HeroSections\HeroSectionResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\HeroSections\HeroSectionResource;
use Illuminate\Routing\Router;


class HeroSectionApiService extends ApiService
{
    protected static string | null $resource = HeroSectionResource::class;

    public static function handlers() : array
    {
        return [
            Handlers\CreateHandler::class,
            Handlers\UpdateHandler::class,
            Handlers\DeleteHandler::class,
            Handlers\PaginationHandler::class,
            Handlers\DetailHandler::class
        ];

    }
}
