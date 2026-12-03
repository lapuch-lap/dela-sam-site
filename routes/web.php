<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// --- ОБЩИЕ МАРШРУТЫ ---
Route::get('/', function () {
    return redirect()->route('login');
});

// Публичная страница "О компании"
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/dashboard', function () {
    $tools = \App\Models\Tool::all();
    return view('dashboard', compact('tools'));
})->middleware(['auth', 'verified'])->name('dashboard');

// --- ЛИЧНЫЙ КАБИНЕТ И ЗАКАЗЫ КЛИЕНТОВ ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Оформление заказа
    Route::post('/order/{tool}', [OrderController::class, 'store'])->name('orders.store');
});

// --- АДМИН-ПАНЕЛЬ ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Главная страница админки
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // Управление инструментами
    Route::get('tools', [ToolController::class, 'index'])->name('tools.index');
    Route::get('tools/create', [ToolController::class, 'create'])->name('tools.create');
    Route::post('tools', [ToolController::class, 'store'])->name('tools.store');
    
    // Управление заказами
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Редактирование страницы "О компании" (для админа)
    Route::get('about', [PageController::class, 'editAbout'])->name('about.edit');
    Route::post('about', [PageController::class, 'updateAbout'])->name('about.update');
});

require __DIR__.'/auth.php';