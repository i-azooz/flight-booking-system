<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية
Route::get('/', [HomeController::class, 'index'])->name('home');

// مسارات المصادقة
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// مسارات تتطلب تسجيل دخول
Route::middleware('auth')->group(function () {
    // لوحة المستخدم
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/my-requests', [UserController::class, 'tripRequests'])->name('user.trip-requests');
    Route::get('/my-messages', [UserController::class, 'messages'])->name('user.messages');
    Route::get('/my-messages/{message}', [UserController::class, 'showMessage'])->name('user.messages.show');
    
    // طلبات الرحلات
    Route::get('/trips', [HomeController::class, 'trips'])->name('trips');
    Route::get('/trips/{trip}', [HomeController::class, 'showTrip'])->name('trips.show');
    Route::post('/trips/{trip}/request', [HomeController::class, 'requestTrip'])->name('trips.request');
    
    // الرسائل
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::post('/contact', [HomeController::class, 'sendMessage']);
    
    // التوصيات
    Route::get('/recommendations', [HomeController::class, 'recommendations'])->name('recommendations');
});

// مسارات المدير
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // إدارة الرحلات
    Route::get('/trips', [AdminController::class, 'trips'])->name('admin.trips');
    Route::get('/trips/create', [AdminController::class, 'createTrip'])->name('admin.trips.create');
    Route::post('/trips', [AdminController::class, 'storeTrip'])->name('admin.trips.store');
    Route::get('/trips/{trip}/edit', [AdminController::class, 'editTrip'])->name('admin.trips.edit');
    Route::put('/trips/{trip}', [AdminController::class, 'updateTrip'])->name('admin.trips.update');
    Route::delete('/trips/{trip}', [AdminController::class, 'deleteTrip'])->name('admin.trips.delete');
    
    // إدارة الوجهات
    Route::get('/destinations', [AdminController::class, 'destinations'])->name('admin.destinations');
    Route::get('/destinations/create', [AdminController::class, 'createDestination'])->name('admin.destinations.create');
    Route::post('/destinations', [AdminController::class, 'storeDestination'])->name('admin.destinations.store');
    Route::get('/destinations/{destination}/edit', [AdminController::class, 'editDestination'])->name('admin.destinations.edit');
    Route::put('/destinations/{destination}', [AdminController::class, 'updateDestination'])->name('admin.destinations.update');
    Route::delete('/destinations/{destination}', [AdminController::class, 'deleteDestination'])->name('admin.destinations.delete');
    
    // إدارة طلبات الرحلات
    Route::get('/trip-requests', [AdminController::class, 'tripRequests'])->name('admin.trip-requests');
    Route::put('/trip-requests/{tripRequest}/status', [AdminController::class, 'updateTripRequestStatus'])->name('admin.trip-requests.status');
    
    // إدارة الرسائل
    Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages');
    Route::get('/messages/{message}', [AdminController::class, 'showMessage'])->name('admin.messages.show');
    Route::post('/messages/{message}/reply', [AdminController::class, 'replyMessage'])->name('admin.messages.reply');
    
    // إدارة التوصيات
    Route::get('/recommendations', [AdminController::class, 'recommendations'])->name('admin.recommendations');
    Route::get('/recommendations/create', [AdminController::class, 'createRecommendation'])->name('admin.recommendations.create');
    Route::post('/recommendations', [AdminController::class, 'storeRecommendation'])->name('admin.recommendations.store');
    Route::get('/recommendations/{recommendation}/edit', [AdminController::class, 'editRecommendation'])->name('admin.recommendations.edit');
    Route::put('/recommendations/{recommendation}', [AdminController::class, 'updateRecommendation'])->name('admin.recommendations.update');
    Route::delete('/recommendations/{recommendation}', [AdminController::class, 'deleteRecommendation'])->name('admin.recommendations.delete');
});