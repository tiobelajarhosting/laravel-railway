<?php
// routes/api.php - INI TEMPAT YANG BENAR

use App\Http\Controllers\Api\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::post('/checkout', [CheckoutController::class, 'checkout']);