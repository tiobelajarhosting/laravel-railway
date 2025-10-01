<?php
namespace App\Filament\Resources\Menus\MenuResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\Menus\MenuResource;
use Illuminate\Routing\Router;


class MenuApiService extends ApiService
{
    protected static string | null $resource = MenuResource::class;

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
