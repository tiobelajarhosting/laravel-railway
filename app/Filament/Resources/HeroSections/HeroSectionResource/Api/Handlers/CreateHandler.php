<?php
namespace App\Filament\Resources\HeroSections\HeroSectionResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\HeroSections\HeroSectionResource;
use App\Filament\Resources\HeroSections\HeroSectionResource\Api\Requests\CreateHeroSectionRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = HeroSectionResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create HeroSection
     *
     * @param CreateHeroSectionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateHeroSectionRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}