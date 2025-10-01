<?php
namespace App\Filament\Resources\HowItWorks\HowItWorkResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\HowItWorks\HowItWorkResource;
use Illuminate\Routing\Router;


class HowItWorkApiService extends ApiService
{
    protected static string | null $resource = HowItWorkResource::class;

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
