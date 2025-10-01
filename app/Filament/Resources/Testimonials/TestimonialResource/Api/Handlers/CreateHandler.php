<?php
namespace App\Filament\Resources\Testimonials\TestimonialResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Filament\Resources\Testimonials\TestimonialResource\Api\Requests\CreateTestimonialRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = TestimonialResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create Testimonial
     *
     * @param CreateTestimonialRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateTestimonialRequest $request)
    {
        $model = new (static::getModel());

        $model->fill($request->all());

        $model->save();

        return static::sendSuccessResponse($model, "Successfully Create Resource");
    }
}