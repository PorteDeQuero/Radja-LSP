<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\LapanganController;
use App\Models\Announcement;
use App\Models\Lapangan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $lapangans = Lapangan::where('is_active', true)
        ->latest()
        ->paginate(2, ['*'], 'lapangan_page')
        ->withQueryString()
        ->fragment('lapangan');
    $announcements = Announcement::where('is_published', true)
        ->latest()
        ->paginate(6, ['*'], 'announcement_page')
        ->withQueryString()
        ->fragment('pengumuman');

    return view('welcome', compact('lapangans', 'announcements'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/penyewa/status-akun', [AuthController::class, 'status'])->name('penyewa.status');
});

Route::middleware(['auth', 'role:penyewa'])
    ->prefix('penyewa')
    ->name('penyewa.')
    ->group(function () {
        Route::get('/dashboard', [BookingController::class, 'index'])->name('dashboard');
        Route::get('/booking', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/booking', [BookingController::class, 'store'])->name('bookings.store');
        Route::get('/riwayat-booking', [BookingController::class, 'index'])->name('bookings.index');
        Route::post('/booking/{booking}/pembayaran', [BookingController::class, 'payment'])->name('bookings.payment');
        Route::get('/pengumuman', function () {
            return view('penyewa.announcements', [
                'announcements' => Announcement::where('is_published', true)
                    ->latest()
                    ->paginate(6)
                    ->withQueryString()
                    ->fragment('pengumuman'),
            ]);
        })->name('announcements');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/akun-penyewa', [AdminController::class, 'accounts'])->name('accounts.index');
        Route::patch('/akun-penyewa/{user}', [AdminController::class, 'updateAccount'])->name('accounts.update');
        Route::get('/booking', [AdminController::class, 'bookings'])->name('bookings.index');
        Route::patch('/booking/{booking}', [AdminController::class, 'updateBooking'])->name('bookings.update');
        Route::get('/pembayaran', [AdminController::class, 'payments'])->name('payments.index');
        Route::patch('/pembayaran/{payment}', [AdminController::class, 'updatePayment'])->name('payments.update');
        Route::patch('/lapangan/{lapangan}/diskon', [LapanganController::class, 'updateDiscount'])->name('lapangans.discount');
        Route::resource('lapangan', LapanganController::class)->except(['show'])->names('lapangans');
        Route::resource('pengumuman', AnnouncementController::class)
            ->except(['show'])
            ->parameters(['pengumuman' => 'announcement'])
            ->names('announcements');
    });
