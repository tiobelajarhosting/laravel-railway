<?php
namespace App\Filament\Resources\HowItWorks\HowItWorkResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\HowItWorks\HowItWorkResource;
use App\Filament\Resources\HowItWorks\HowItWorkResource\Api\Requests\UpdateHowItWorkRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = HowItWorkResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update HowItWork
     *
     * @param UpdateHowItWorkRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateHowItWorkRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}