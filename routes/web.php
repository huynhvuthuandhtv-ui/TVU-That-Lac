<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RecoveryRequestController;

// =====================================
// TRANG CHỦ
// =====================================
Route::get('/', function () {
    return view('welcome');
});

// =====================================
// ĐĂNG KÝ
// =====================================
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

// =====================================
// ĐĂNG NHẬP
// =====================================
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// =====================================
// ĐĂNG XUẤT
// =====================================
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// =====================================
// DANH SÁCH BÀI ĐĂNG
// =====================================
Route::get('/posts', [PostController::class, 'index'])
    ->name('posts.index');

// =====================================
// CÁC CHỨC NĂNG CẦN ĐĂNG NHẬP
// =====================================
Route::middleware('auth')->group(function () {

    // TẠO BÀI ĐĂNG MỚI
    Route::get('/posts/create', [PostController::class, 'create'])
        ->name('posts.create');

    // LƯU BÀI ĐĂNG
    Route::post('/posts', [PostController::class, 'store'])
        ->name('posts.store');

    // ĐĂNG KÝ NHẬN LẠI ĐỒ
    Route::get(
        '/posts/{post}/recovery-request',
        [RecoveryRequestController::class, 'create']
    )->name('recovery.create');

    Route::post(
        '/posts/{post}/recovery-request',
        [RecoveryRequestController::class, 'store']
    )->name('recovery.store');

    // BÁO ĐÃ TÌM THẤY ĐỒ - TRẢ ĐỒ
    Route::get(
        '/posts/{post}/return',
        [RecoveryRequestController::class, 'returnCreate']
    )->name('recovery.return.create');

    Route::post(
        '/posts/{post}/return',
        [RecoveryRequestController::class, 'returnStore']
    )->name('recovery.return.store');
});

// =====================================
// KHU VỰC QUẢN TRỊ
// =====================================
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // QUẢN LÝ TẤT CẢ BÀI ĐĂNG
        Route::get(
            '/posts',
            [AdminController::class, 'index']
        )->name('posts.index');

        // DUYỆT BÀI ĐĂNG
        Route::post(
            '/posts/{id}/approve',
            [AdminController::class, 'approve']
        )->name('posts.approve');

        // TỪ CHỐI BÀI ĐĂNG
        Route::post(
            '/posts/{id}/reject',
            [AdminController::class, 'reject']
        )->name('posts.reject');

        // XÓA BÀI ĐĂNG
        Route::delete(
            '/posts/{id}',
            [AdminController::class, 'destroy']
        )->name('posts.destroy');

        // DANH SÁCH YÊU CẦU NHẬN LẠI ĐỒ
        Route::get(
            '/recovery-requests',
            [AdminController::class, 'recoveryRequests']
        )->name('recovery-requests.index');

        // CHI TIẾT YÊU CẦU
        Route::get(
            '/recovery-requests/{id}',
            [AdminController::class, 'showRecoveryRequest']
        )->name('recovery-requests.show');

        // DUYỆT YÊU CẦU
        Route::post(
            '/recovery-requests/{id}/approve',
            [AdminController::class, 'approveRecoveryRequest']
        )->name('recovery-requests.approve');

        // TỪ CHỐI YÊU CẦU
        Route::post(
            '/recovery-requests/{id}/reject',
            [AdminController::class, 'rejectRecoveryRequest']
        )->name('recovery-requests.reject');
    });

// =====================================
// CHI TIẾT BÀI ĐĂNG
// PHẢI ĐẶT SAU /posts/create
// =====================================
Route::get('/posts/{post}', [PostController::class, 'show'])
    ->whereNumber('post')
    ->name('posts.show');
