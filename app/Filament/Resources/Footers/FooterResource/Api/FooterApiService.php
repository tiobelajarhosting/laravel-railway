<?php
namespace App\Filament\Resources\Footers\FooterResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\Footers\FooterResource;
use Illuminate\Routing\Router;


class FooterApiService extends ApiService
{
    protected static string | null $resource = FooterResource::class;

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
