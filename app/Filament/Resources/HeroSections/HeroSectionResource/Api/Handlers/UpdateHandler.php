<?php
namespace App\Filament\Resources\HeroSections\HeroSectionResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\HeroSections\HeroSectionResource;
use App\Filament\Resources\HeroSections\HeroSectionResource\Api\Requests\UpdateHeroSectionRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = HeroSectionResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update HeroSection
     *
     * @param UpdateHeroSectionRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateHeroSectionRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}