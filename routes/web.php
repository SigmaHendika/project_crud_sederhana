<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\MakananController;
use App\Http\Controllers\MinumanController;
use App\Http\Controllers\DibagikanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Controller;

// Dashboard: Bisa diakses admin & donatur
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');
Route::get('dibagikan/chart/',[DibagikanController::class, 'chart'])->middleware(['auth'])->name('dibagikan.chart');


// Semua route lain: Hanya admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('donatur/index', [DonaturController::class, 'index'])->name('donatur.index');
    Route::get('donatur/create', [DonaturController::class, 'create'])->name('donatur.create');
    Route::post('donatur/store', [DonaturController::class, 'store'])->name('donatur.store');
    Route::get('donatur/edit/{id}', [DonaturController::class, 'edit'])->name('donatur.edit');
    Route::put('donatur/update/{id}', [DonaturController::class, 'update'])->name('donatur.update');
    Route::delete('donatur/destroy/{id}', [DonaturController::class, 'destroy'])->name('donatur.destroy');

    Route::get('makanan/index', [MakananController::class, 'index'])->name('makanan-index');
    Route::get('makanan/create', [MakananController::class, 'create'])->name('makanan-create');
    Route::post('makanan/store', [MakananController::class, 'store'])->name('makanan.store');
    Route::get('makanan/edit/{id}', [MakananController::class, 'edit'])->name('makanan-edit');
    Route::put('makanan/update/{id}', [MakananController::class, 'update'])->name('makanan-update');
    Route::delete('makanan/destroy/{id}', [MakananController::class, 'destroy'])->name('makanan-destroy');

    Route::get('minuman/index', [MinumanController::class, 'index'])->name('minuman-index');
    Route::get('minuman/create', [MinumanController::class, 'create'])->name('minuman-create');
    Route::post('minuman/store', [MinumanController::class, 'store'])->name('minuman.store');
    Route::get('minuman/edit/{id}', [MinumanController::class, 'edit'])->name('minuman-edit');
    Route::put('minuman/update/{id}', [MinumanController::class, 'update'])->name('minuman-update');
    Route::delete('minuman/destroy/{id}', [MinumanController::class, 'destroy'])->name('minuman-destroy');

    Route::get('dibagikan/index', [DibagikanController::class, 'index'])->name('dibagikan-index');
    Route::get('dibagikan/create', [DibagikanController::class, 'create'])->name('dibagikan-create');
    Route::post('dibagikan/store', [DibagikanController::class, 'store'])->name('dibagikan.store');
    Route::get('dibagikan/edit/{id}', [DibagikanController::class, 'edit'])->name('dibagikan-edit');
    Route::put('dibagikan/update/{id}', [DibagikanController::class, 'update'])->name('dibagikan-update');
    Route::delete('dibagikan/destroy/{id}', [DibagikanController::class, 'destroy'])->name('dibagikan-destroy');


    Route::get('/assign-role/{user}/{role}', [Controller::class, 'assignRoleToUser']);
    Route::get('/about', function () {
        return view('about');
    })->name('about');
});

// Route public (tanpa role)
Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';