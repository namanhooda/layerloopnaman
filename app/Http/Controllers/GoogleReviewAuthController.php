<?php

namespace App\Http\Controllers;

use Google\Client;
use Illuminate\Http\Request;

class GoogleReviewAuthController extends Controller
{
    private function googleClient()
    {
        $client = new Client();

        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));

        $client->setRedirectUri(
    config('services.google.reviews_redirect')
        );

        $client->addScope(
            'https://www.googleapis.com/auth/business.manage'
        );

        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return $client;
    }

    public function redirect()
    {
        $client = $this->googleClient();

        return redirect()->away($client->createAuthUrl());
    }

   
public function callback(Request $request)
{

    dd([
        'full_url' => $request->fullUrl(),
        'query' => $request->query(),
        'method' => $request->method(),
    ]);
    // Check if Google returned an error
    if ($request->has('error')) {
        return response()->json([
            'success' => false,
            'message' => $request->get('error'),
            'description' => $request->get('error_description'),
        ], 400);
    }

    // Check authorization code
    $code = $request->query('code');

    if (!$code) {
        return response()->json([
            'success' => false,
            'message' => 'Google authorization code is missing.',
            'received_parameters' => $request->query(),
        ], 400);
    }

    try {
        $client = $this->googleClient();

        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            return response()->json([
                'success' => false,
                'message' => $token['error'],
                'description' => $token['error_description'] ?? null,
            ], 400);
        }

        if (empty($token['refresh_token'])) {
            return response()->json([
                'success' => false,
                'message' => 'Refresh token not received. Revoke the previous app permission and reconnect.',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Google Reviews connected successfully!',
            'refresh_token' => $token['refresh_token'],
        ]);

    } catch (\Throwable $e) {

        \Log::error('Google Reviews OAuth Error', [
            'message' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Google authentication failed.',
            'error' => $e->getMessage(),
        ], 400);
    }
}

}
