<?php
namespace App\Filament\Resources\Testimonials\TestimonialResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Filament\Resources\Testimonials\TestimonialResource\Api\Requests\UpdateTestimonialRequest;

class UpdateHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = TestimonialResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::PUT;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }


    /**
     * Update Testimonial
     *
     * @param UpdateTestimonialRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(UpdateTestimonialRequest $request)
    {
        $id = $request->route('id');

        $model = static::getModel()::find($id);

        if (!$model) return static::sendNotFoundResponse();

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Update Resource");
    }
}