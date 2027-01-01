<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Notifications\AdminPushNotification;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    // Save browser subscription
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'endpoint' => 'required|url|max:2048',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        $request->user()->updatePushSubscription(
            $validated['endpoint'],
            $validated['keys']['p256dh'],
            $validated['keys']['auth']
        );

        return response()->json([
            'success' => true,
            'message' => 'Notifications enabled successfully!'
        ]);
    }

    // Send test notification
    public function test(Request $request)
    {
        $user = $request->user();

        if (!$user->pushSubscriptions()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Please enable notifications first.'
            ], 422);
        }

        $user->notify(new AdminPushNotification(
            'LayerLoop Test Notification',
            'Great! Your push notifications are working successfully.',
            route('dashboard'),
            'layerloop-test'
        ));

        return response()->json([
            'success' => true,
            'message' => 'Test notification sent!'
        ]);
    }
}