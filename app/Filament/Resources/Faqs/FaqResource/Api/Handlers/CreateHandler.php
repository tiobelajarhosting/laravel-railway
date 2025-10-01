<?php
namespace App\Filament\Resources\Faqs\FaqResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\Faqs\FaqResource;
use App\Filament\Resources\Faqs\FaqResource\Api\Requests\CreateFaqRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = FaqResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Faq
     *
     * @param CreateFaqRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateFaqRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}