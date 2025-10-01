<?php
namespace App\Filament\Resources\CartItems\CartItemResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\CartItems\CartItemResource;
use App\Filament\Resources\CartItems\CartItemResource\Api\Requests\CreateCartItemRequest;

class CreateHandler extends Handlers {
    public static string | null $uri = '/';
    public static string | null $resource = CartItemResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::POST;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Create CartItem
     *
     * @param CreateCartItemRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handler(CreateCartItemRequest $request)
{
    $model = new (static::getModel());
    $model->fill($request->only(['user_id','menu_id','quantity','price']));
    $model->save();

    $model->load(['user', 'menu']);

    return static::sendSuccessResponse($model, "Successfully Create Resource");
}


}