<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\IdentityController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\MessageController;

/*
|--------------------------------------------------------------------------
| Rute Publik (Portfolio View)
|--------------------------------------------------------------------------
*/

// Halaman utama portofolio
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');

// Rute unduh resume secara publik
Route::get('/download-resume', [PortfolioController::class, 'downloadResume'])->name('resume.download');

// Rute Kirim Pesan dari Formulir Kontak (Publik)
Route::post('/contact/send', [MessageController::class, 'store'])->name('contact.send');


/*
|--------------------------------------------------------------------------
| Rute Guest (Hanya untuk tamu yang belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Rute Terproteksi (Admin Area & Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // Dashboard Utama Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Fungsi Keluar Sistem
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    /*
    |----------------------------------------------------------------------
    | Manajemen Konten Admin (Prefix: /admin)
    |----------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        
        // 1. Manajemen Identitas (Hero Section)
        Route::get('/identity', [IdentityController::class, 'index'])->name('admin.identity.index');
        Route::put('/identity/update', [IdentityController::class, 'update'])->name('admin.identity.update');

        // 2. Manajemen "Tentang Saya" (About Me)
        Route::get('/about', [AboutController::class, 'index'])->name('admin.about.index');
        Route::put('/about/update', [AboutController::class, 'update'])->name('admin.about.update');

        // 3. Manajemen Galeri Proyek (CRUD Projects)
        Route::resource('projects', ProjectController::class)->names('admin.projects');

        // 4. Manajemen Layanan Inti (Core Services)
        Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
        Route::put('/services/heading', [ServiceController::class, 'updateHeading'])->name('admin.services.updateHeading');
        
        // CRUD Item Layanan (Custom Names)
        Route::resource('service-items', ServiceController::class)->except(['index'])->names([
            'create'  => 'admin.services.create',
            'store'   => 'admin.services.store',
            'edit'    => 'admin.services.edit',
            'update'  => 'admin.services.update',
            'destroy' => 'admin.services.destroy',
        ]);

        // 5. Manajemen Pesan Masuk (Inbox)
        Route::get('/messages', [MessageController::class, 'index'])->name('admin.messages.index');
        Route::delete('/messages/{id}', [MessageController::class, 'destroy'])->name('admin.messages.destroy');
        Route::put('/messages/{id}/read', [MessageController::class, 'markAsRead'])->name('admin.messages.read');

    });
});