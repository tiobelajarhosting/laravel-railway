<?php
namespace App\Filament\Resources\CartItems\CartItemResource\Api\Handlers;

use Illuminate\Http\Request;
use Rupadana\ApiService\Http\Handlers;
use App\Filament\Resources\CartItems\CartItemResource;

class DeleteHandler extends Handlers {
    public static string | null $uri = '/{id}';
    public static string | null $resource = CartItemResource::class;
public static bool $public = true;
    public static function getMethod()
    {
        return Handlers::DELETE;
    }

    public static function getModel() {
        return static::$resource::getModel();
    }

    /**
     * Delete CartItem
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
public function handler(Request $request)
{
    $id = $request->route('id');

    $model = static::getModel()::with(['user', 'menu'])->find($id);

    if (!$model) return static::sendNotFoundResponse();

    $model->delete();

    // tetap load relasi agar response menampilkan nama user & menu
    $model->load(['user', 'menu']);

    return static::sendSuccessResponse($model, "Successfully Delete Resource");
}

}