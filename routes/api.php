<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

use App\Http\Controllers\Api\ShiprocketCatalogController;
use App\Http\Controllers\ShiprocketCheckoutWebhookController;





use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/whatsapp/webhook', function (Request $request) {

    $verifyToken = env('WHATSAPP_VERIFY_TOKEN');

    if (
        $request->hub_mode === 'subscribe' &&
        $request->hub_verify_token === $verifyToken
    ) {
        return response($request->hub_challenge, 200);
    }

    return response('Verification failed', 403);

});

Route::post('/whatsapp/webhook', function (Request $request) {

    \Log::info('WhatsApp Webhook:', $request->all());

    return response()->json(['success' => true]);

});




Route::get('/shiprocket/products', [ShiprocketCatalogController::class, 'products']);
Route::get('/shiprocket/collections', [ShiprocketCatalogController::class, 'collections']);


Route::post(
    '/webhooks/shiprocket-checkout',
    [ShiprocketCheckoutWebhookController::class, 'handle']
)->name('shiprocket.checkout.order.webhook');

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
