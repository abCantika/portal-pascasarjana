<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Portal\FacilityController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\PostController;
use App\Http\Controllers\Portal\ProfilController;
use App\Http\Controllers\Portal\SeminarController;
use App\Http\Controllers\Portal\StudyProgramController;
use App\Support\AdminResources;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('program.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('program.show');
Route::get('/jadwal-seminar', [SeminarController::class, 'index'])->name('seminar.index');
Route::get('/jadwal-seminar/{slug}', [SeminarController::class, 'show'])->name('seminar.show');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas');
Route::get('/berita', [PostController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('berita.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

/*
|--------------------------------------------------------------------------
| Panel Admin (CRUD Dinamis + RBAC)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,editor'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

        foreach (AdminResources::all() as $key => $meta) {
            $resourceRoute = Route::resource($key, $meta['controller'], ['except' => ['show']])
                ->parameters([$key => 'resource'])
                ->whereNumber('resource');

            // Jika di AdminResources ada pembatasan role per resource (mis. users khusus admin)
            if (! empty($meta['roles'])) {
                $resourceRoute->middleware('role:'.implode(',', $meta['roles']));
            }
        }
    });