<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Mobile\AuthController;
use App\Http\Controllers\Api\Mobile\HousekeepingTaskController;
use App\Http\Controllers\Api\Mobile\MaintenanceRequestController;
use App\Http\Controllers\Api\Mobile\DigitalKeyController;
use App\Http\Controllers\Api\Mobile\GuestReviewController;
use App\Http\Controllers\Api\Mobile\PushNotificationController;
use App\Http\Controllers\Api\Mobile\PaystackController;
use App\Http\Controllers\Api\Mobile\OrderSSEController;
use App\Http\Controllers\Api\Mobile\SyncController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\Mobile\PosCryptoController;
use App\Http\Controllers\RestaurantOrderController;
use App\Http\Controllers\HelpdeskTicketController;

Route::prefix('v2/mobile')->group(function () {

    // Public routes
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);

    // Paystack webhook (no auth - called by Paystack)
    Route::post('paystack/webhook', [PaystackController::class, 'webhook']);

    // Paystack callback (no auth - redirect from browser)
    Route::get('paystack/callback', [PaystackController::class, 'callback'])->name('api.mobile.paystack.callback');

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/user', [AuthController::class, 'user']);
        Route::post('auth/biometric-challenge', [AuthController::class, 'biometricChallenge']);
        Route::post('auth/biometric-verify', [AuthController::class, 'biometricVerify']);
        Route::post('devices/register', [AuthController::class, 'registerDevice']);

        // Guest - Bookings (delegates to existing controller)
        Route::get('bookings', [BookingController::class, 'index']);
        Route::post('bookings', [BookingController::class, 'store']);
        Route::get('bookings/{booking}', [BookingController::class, 'show']);
        Route::put('bookings/{booking}', [BookingController::class, 'update']);

        // Guest - Dining / Orders
        Route::get('dining/menu', [\App\Http\Controllers\MenuController::class, 'index']);
        Route::get('dining/orders', [RestaurantOrderController::class, 'index']);
        Route::post('dining/orders', [RestaurantOrderController::class, 'store']);
        Route::get('dining/orders/{order}/sse', [OrderSSEController::class, 'stream']);

        // Paystack (guest payments)
        Route::post('paystack/initialize', [PaystackController::class, 'initialize']);
        Route::get('paystack/verify', [PaystackController::class, 'verify']);

        // Guest - Communications / Tickets
        Route::apiResource('communications/tickets', HelpdeskTicketController::class)->only([
            'index', 'store', 'show',
        ]);

        // Housekeeping Tasks (staff)
        Route::get('housekeeping-tasks', [HousekeepingTaskController::class, 'index']);
        Route::post('housekeeping-tasks', [HousekeepingTaskController::class, 'store']);
        Route::get('housekeeping-tasks/{housekeepingTask}', [HousekeepingTaskController::class, 'show']);
        Route::put('housekeeping-tasks/{housekeepingTask}', [HousekeepingTaskController::class, 'update']);
        Route::post('housekeeping-tasks/{housekeepingTask}/complete', [HousekeepingTaskController::class, 'complete']);

        // Maintenance Requests (staff)
        Route::get('maintenance-requests', [MaintenanceRequestController::class, 'index']);
        Route::post('maintenance-requests', [MaintenanceRequestController::class, 'store']);
        Route::get('maintenance-requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'show']);
        Route::put('maintenance-requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'update']);

        // Digital Keys (guest)
        Route::get('digital-keys', [DigitalKeyController::class, 'index']);
        Route::get('digital-keys/{digitalKey}', [DigitalKeyController::class, 'show']);
        Route::post('digital-keys/sync', [DigitalKeyController::class, 'sync']);
        Route::post('digital-keys/access-log', [DigitalKeyController::class, 'accessLog']);

        // Guest Reviews
        Route::get('reviews', [GuestReviewController::class, 'index']);
        Route::post('reviews', [GuestReviewController::class, 'store']);

        // Push Notifications
        Route::get('notifications', [PushNotificationController::class, 'index']);
        Route::get('notifications/unread-count', [PushNotificationController::class, 'unreadCount']);
        Route::post('notifications/{pushNotification}/read', [PushNotificationController::class, 'markRead']);
        Route::post('notifications/mark-all-read', [PushNotificationController::class, 'markAllRead']);
        Route::get('notification-preferences', [PushNotificationController::class, 'preferences']);
        Route::put('notification-preferences', [PushNotificationController::class, 'updatePreferences']);

        // Sync (WatermelonDB offline sync)
        Route::post('sync/pull', [SyncController::class, 'pull']);
        Route::post('sync/push', [SyncController::class, 'push']);

        // POS Crypto (staff/frontdesk terminals)
        Route::prefix('pos')->group(function () {
            Route::post('register', [PosCryptoController::class, 'register']);
            Route::post('heartbeat', [PosCryptoController::class, 'heartbeat']);
            Route::post('payment', [PosCryptoController::class, 'payment']);
            Route::get('transaction/{id}', [PosCryptoController::class, 'transaction']);
            Route::get('wallet/default', [PosCryptoController::class, 'defaultWallet']);
        });
    });
});
