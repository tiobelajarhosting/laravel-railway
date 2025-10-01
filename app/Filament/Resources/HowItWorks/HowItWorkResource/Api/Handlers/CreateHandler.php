<?php
namespace App\Filament\Resources\HowItWorks\HowItWorkResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\HowItWorks\HowItWorkResource;
use App\Filament\Resources\HowItWorks\HowItWorkResource\Api\Requests\CreateHowItWorkRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = HowItWorkResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create HowItWork
     *
     * @param CreateHowItWorkRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateHowItWorkRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}