<?php

namespace App\Http\Controllers\API;

use App\Enum\SubscriptionStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Log;

class RevenueCatWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        // Retrieve the Authorization header
        $authorizationHeader = $request->header('Authorization');
        // Retrieve the expected token from environment variables
        $expectedToken = 'Bearer ' . config('services.revenuecat.webhook_secret');
        // Verify the Authorization header using hash_equals
        if (!$authorizationHeader || !hash_equals($expectedToken, $authorizationHeader)) {
            Log::error('Invalid Authorization header in webhook request.');
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Proceed with processing the webhook
        $event = $request->all();


        // Extract necessary data from the webhook
        $userId = $event['event']['app_user_id'] ?? null;
        $eventType = $event['event']['type'] ?? null;

        $event = $event['event'] ?? null;

        if (!$userId || !$eventType) {
            Log::error('Invalid webhook data: missing user ID or event type.');
            return response()->json(['message' => 'Invalid data'], 400);
        }

        // Find the user by user_id
        $user = User::findOrFail($userId);


        if (!$user) {
            Log::error('User not found for user_id: ' . $userId);
            return response()->json(['message' => 'User not found'], 404);
        }

        // Handle different event types
        switch ($eventType) {
            case 'PRODUCT_CHANGE':
            case 'INITIAL_PURCHASE':
                $this->handleInitialPurchase($user, $event);
                break;

            case 'RENEWAL':
                $this->handleRenewal($user, $event);
                break;

            case 'CANCELLATION':
                $this->handleCancellation($user, $event);
                break;

            case 'EXPIRATION':
                $this->handleExpiration($user, $event);
                break;
            case 'NON_RENEWING_PURCHASE':
                $this->handleNonRenewingPurchase($user, $event);
                break;
            case 'SUBSCRIPTION_EXTENDED':
                $this->handleSubscriptionExtended($user, $event);
                break;
            case 'UNCANCELLATION':
                $this->handleUncancellation($user, $event);
                break;
            case 'SUBSCRIPTION_PAUSED':
                $this->handleSubscriptionPaused($user, $event);
                break;
            default:
                Log::warning('Unhandled event type: ' . $eventType);
                return response()->json(['message' => 'Unhandled event type'], 200);
        }

        // Return a successful response
        return response()->json(['message' => 'Event processed successfully'], 200);
    }

    private function handleInitialPurchase(User $user, array $event)
    {
        $user->subscription_status = SubscriptionStatus::ACTIVE;
        $user->subscription_start_date = now();
        $user->subscription_end_date = $event['expiration_at_ms'] / 1000 ?? null;
        $user->product_id = $event['product_id'] ?? null;
        $user->last_event_at = now();
        $user->save();
    }

    private function handleRenewal(User $user, array $event)
    {
        $user->subscription_status = SubscriptionStatus::ACTIVE;
        $user->subscription_end_date = $event['expiration_at_ms'] / 1000 ?? null;
        $user->last_event_at = now();
        $user->save();
    }

    private function handleCancellation(User $user, array $event)
    {
        $user->subscription_status = SubscriptionStatus::CANCELLED;
        $user->subscription_end_date = now();
        $user->last_event_at = now();
        $user->save();
    }

    private function handleExpiration(User $user, array $event)
    {
        $user->subscription_status = SubscriptionStatus::EXPIRED;
        $user->last_event_at = now();
        $user->save();
    }

    private function handleNonRenewingPurchase(User $user, array $event)
    {
        $user->subscription_status = SubscriptionStatus::NON_RENEWING;
        $user->subscription_start_date = now();
        $user->subscription_end_date = $event['expiration_at_ms'] / 1000 ?? null;
        $user->product_id = $event['product_id'] ?? null;
        $user->last_event_at = now();
        $user->save();
    }
    private function handleSubscriptionExtended(User $user, array $event)
    {
        $newExpiration = $event['expiration_at_ms'] / 1000 ?? null;
        $user->subscription_end_date = $newExpiration;
        $user->last_event_at = now();
        $user->save();
    }
    private function handleUncancellation(User $user, array $event)
    {
        $user->subscription_status = SubscriptionStatus::ACTIVE;
        $user->last_event_at = now();
        $user->save();
    }
    private function handleSubscriptionPaused(User $user, array $event)
    {
        $user->subscription_status = SubscriptionStatus::PAUSED;
        $user->last_event_at = now();
        $user->save();
    }
}
