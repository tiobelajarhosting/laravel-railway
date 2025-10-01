<?php
// app/Http/Controllers/Api/CheckoutController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(Request $request)
    {
        DB::beginTransaction();
        
        try {
            // Validasi request
            $validated = $request->validate([
                'user_id' => 'required|exists:users,id',
                'total_price' => 'required|numeric',
                'payment_method' => 'required|string',
                'items' => 'required|array',
                'items.*.menu_id' => 'required|exists:menus,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.price' => 'required|numeric',
                'items.*.total_price' => 'required|numeric',
            ]);

            // 1. Buat Order
            $order = Order::create([
                'user_id' => $validated['user_id'],
                'total_price' => $validated['total_price'], // ✅ PERBAIKI: tambahkan tanda kutip
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
            ]);

            // 2. Buat Order Items
            foreach ($validated['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total_price' => $item['total_price'],
                ]);
            }

            // 3. Hapus Cart Items user tersebut
            CartItem::where('user_id', $validated['user_id'])->delete();

            DB::commit();

            // Return response
            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => [
                    'order' => $order,
                    'order_items' => $order->orderItems
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Checkout failed: ' . $e->getMessage(),
                'data' => null
            ], 500);
        }
    }
}