<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DropdownController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::get('admin/login', [AuthController::class, 'showAdmin'])->name('admin.login')->middleware(['guest']);
Route::get('admin', [AuthController::class, 'showAdmin'])->name('admin.login')->middleware(['guest']);
Route::post('admin/login', [AuthController::class, 'authenticateAdmin']);

Route::get('login', [AuthController::class, 'show'])->name('login')->middleware(['guest']);
Route::post('login', [AuthController::class, 'authenticate']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'createUser']);

Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware(['auth']);

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'show'])->name('admin.dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Hostel Management
    Route::get('/hostels', [AdminController::class, 'hostels'])->name('admin.hostels');
    Route::get('/hostels/create', [AdminController::class, 'createHostel'])->name('admin.hostels.create');
    Route::post('/hostels', [AdminController::class, 'storeHostel'])->name('admin.hostels.store');
    Route::get('/hostels/{hostel}/edit', [AdminController::class, 'editHostel'])->name('admin.hostels.edit');
    Route::put('/hostels/{hostel}', [AdminController::class, 'updateHostel'])->name('admin.hostels.update');
    Route::delete('/hostels/{hostel}', [AdminController::class, 'deleteHostel'])->name('admin.hostels.delete');

    // Room Management
    Route::get('/rooms', [AdminController::class, 'rooms'])->name('admin.rooms');
    Route::get('/rooms/create', [AdminController::class, 'createRoom'])->name('admin.rooms.create');
    Route::post('/rooms', [AdminController::class, 'storeRoom'])->name('admin.rooms.store');
    Route::get('/rooms/{room}/edit', [AdminController::class, 'editRoom'])->name('admin.rooms.edit');
    Route::put('/rooms/{room}', [AdminController::class, 'updateRoom'])->name('admin.rooms.update');
    Route::delete('/rooms/{room}', [AdminController::class, 'deleteRoom'])->name('admin.rooms.delete');

    // Student Management
    Route::get('/students', [AdminController::class, 'students'])->name('admin.students');
    Route::get('/students/{student}/edit', [AdminController::class, 'editStudent'])->name('admin.students.edit');
    Route::put('/students/{student}', [AdminController::class, 'updateStudent'])->name('admin.students.update');
    Route::delete('/students/{student}', [AdminController::class, 'deleteStudent'])->name('admin.students.delete');

    // Booking Management
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
    Route::patch('/bookings/{booking}/confirm', [AdminController::class, 'confirmBooking'])->name('admin.bookings.confirm');
    Route::patch('/bookings/{booking}/cancel', [AdminController::class, 'cancelBooking'])->name('admin.bookings.cancel');

    // AJAX Routes
    Route::get('/floors', [AdminController::class, 'getFloors'])->name('admin.floors');
});

// Profile Routes (for both admin and students)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.upload-photo');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');
    Route::get('/reserve', [DashboardController::class, 'reserve'])->name('reserve');
    Route::get('/checkout', [DashboardController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/pop', [DashboardController::class, 'pop'])->name('checkout.pop');
    Route::post('/checkout/card', [DashboardController::class, 'card'])->name('checkout.card');
    Route::get('/myroom', [DashboardController::class, 'myRoom'])->name('my.room');

    // Payment Routes
    Route::post('/payment/initialize', [PaymentController::class, 'initialize'])->name('payment.initialize');
    Route::post('/payment/verify', [PaymentController::class, 'verify'])->name('payment.verify');
    Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

    // Dropdown Routes
    Route::get('/hostel/{hostel}', [DropdownController::class, 'hostel'])->name('hostel');
    Route::get('/floor/{floor}', [DropdownController::class, 'floor'])->name('floor');
    Route::get('/room/{room}', [DropdownController::class, 'room'])->name('room');
});
