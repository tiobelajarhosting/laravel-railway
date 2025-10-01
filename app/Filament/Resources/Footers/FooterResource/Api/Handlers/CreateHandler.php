<?php
namespace App\Filament\Resources\Footers\FooterResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\Footers\FooterResource;
use App\Filament\Resources\Footers\FooterResource\Api\Requests\CreateFooterRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = FooterResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Footer
     *
     * @param CreateFooterRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateFooterRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}