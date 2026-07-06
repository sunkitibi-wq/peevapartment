<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StaffJobController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ApartmentController;
use App\Http\Controllers\GymMemberController;
use App\Http\Controllers\PoolVisitorController;
use App\Http\Controllers\RestaurantOrderController;
use App\Http\Controllers\FbMenuStatusController;
use App\Http\Controllers\FinanceLedgerController;
use App\Http\Controllers\AppSettingController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CommunityPostController;
use App\Http\Controllers\HelpdeskTicketController;
use App\Http\Controllers\CommNotificationController;
use App\Http\Controllers\StaffAccountController;
use App\Http\Controllers\StaffRoleController;
use App\Http\Controllers\LoginLogController;
use App\Http\Controllers\Api\TenantController;

use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\LeaveRequestController;
use App\Http\Controllers\Api\AttendanceLogController;
use App\Http\Controllers\Api\PayrollLogController;
use App\Http\Controllers\Api\VisitorController;
use App\Http\Controllers\Api\PreRegistrationController;
use App\Http\Controllers\Api\EmployeeAccessLogController;
use App\Http\Controllers\Api\RoomConditionController;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/staff-login', [AuthController::class, 'staffLogin']);
Route::get('/tenant/{subdomain}', [TenantController::class, 'show']);
Route::get('/tenants', [TenantController::class, 'index']);
Route::post('/tenants', [TenantController::class, 'store']);
Route::put('/tenants/{id}', [TenantController::class, 'update']);
Route::delete('/tenants/{id}', [TenantController::class, 'destroy']);

// Mobile v2 API routes
require __DIR__.'/mobile.php';

// Public endpoints for Frontend (Guest access)
Route::middleware([\App\Http\Middleware\CheckTenantSubscription::class])->group(function () {
    Route::get('/apartments', [ApartmentController::class, 'index']);
    Route::get('/apartments/{apartment}', [ApartmentController::class, 'show']);
    Route::post('/bookings', [BookingController::class, 'store']);
});

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

// Subscription routes (unprotected by subscription check so they can view and pay)
    Route::get('/subscription/status', [\App\Http\Controllers\Api\SubscriptionController::class, 'status']);
    Route::post('/subscription/subscribe', [\App\Http\Controllers\Api\SubscriptionController::class, 'subscribe']);

    // Tenant-isolated models (Protected by Subscription check)
    Route::middleware([\App\Http\Middleware\CheckTenantSubscription::class])->group(function () {
        Route::apiResource('staff-jobs', StaffJobController::class);
        Route::apiResource('bookings', BookingController::class)->except(['store']);
        Route::apiResource('apartments', ApartmentController::class)->except(['index', 'show']);
        Route::apiResource('gym-members', GymMemberController::class);
        Route::apiResource('pool-visitors', PoolVisitorController::class);
        Route::apiResource('restaurant-orders', RestaurantOrderController::class);
        Route::apiResource('fb-menu-status', FbMenuStatusController::class);
        Route::apiResource('finance-ledgers', FinanceLedgerController::class);
        Route::apiResource('app-settings', AppSettingController::class);
        Route::apiResource('announcements', AnnouncementController::class);
        Route::apiResource('community-posts', CommunityPostController::class);
        Route::apiResource('helpdesk-tickets', HelpdeskTicketController::class);
        Route::apiResource('comm-notifications', CommNotificationController::class);
        Route::apiResource('staff-accounts', StaffAccountController::class);
        Route::apiResource('staff-roles', StaffRoleController::class);
        Route::apiResource('login-logs', LoginLogController::class);
        
        // Phase 4 Routes
        Route::apiResource('employees', EmployeeController::class);
        Route::apiResource('leave-requests', LeaveRequestController::class);
        Route::apiResource('attendance-logs', AttendanceLogController::class);
        Route::apiResource('payroll-logs', PayrollLogController::class);
        Route::apiResource('visitors', VisitorController::class);
        Route::apiResource('pre-registrations', PreRegistrationController::class);
        Route::apiResource('employee-access-logs', EmployeeAccessLogController::class);
        Route::apiResource('room-conditions', RoomConditionController::class);
        
        // Inventory & Store Routes
        Route::apiResource('inventory', \App\Http\Controllers\Api\InventoryController::class);
        Route::post('inventory/{id}/transaction', [\App\Http\Controllers\Api\InventoryController::class, 'transaction']);
    });
});
