<?php
namespace App\Filament\Resources\Testimonials\TestimonialResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\Testimonials\TestimonialResource;
use Illuminate\Routing\Router;


class TestimonialApiService extends ApiService
{
    protected static string | null $resource = TestimonialResource::class;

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
