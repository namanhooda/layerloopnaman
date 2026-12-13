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





use Illuminate\Support\Facades\Log;

// Meta webhook verification
Route::get('/whatsapp/webhook', function (Request $request) {

    $verifyToken = config('services.whatsapp.verify_token');

    $mode = $request->query('hub_mode');
    $token = $request->query('hub_verify_token');
    $challenge = $request->query('hub_challenge');

    if ($mode === 'subscribe' && $token === $verifyToken) {
        return response($challenge, 200)
            ->header('Content-Type', 'text/plain');
    }

    return response('Verification failed', 403);
});

// Receive WhatsApp notifications
Route::post('/whatsapp/webhook', function (Request $request) {

    Log::info('WhatsApp Webhook:', $request->all());

    return response()->json(['success' => true], 200);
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
