<?php

use App\Http\Controllers\Admin\CertificateController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Editor\DashboardController as EditorDashboardController;
use App\Http\Controllers\Editor\EquivalencyRequestController;

use App\Http\Controllers\Editor\MajorController;




Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');



Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get(
            '/requests/{request}/analyze',
            [CertificateController::class, 'analyze']
        )->name('requests.analyze');

        Route::get('/requests/{equivalencyRequest}', [EquivalencyRequestController::class, 'show'])
        ->name('requests.show');

        Route::post('/requests/{request}/analyze',
            [EquivalencyRequestController::class, 'analyze']
        )
        ->name('requests.analyze');
});



Route::middleware(['auth', 'editor'])
    ->prefix('editor')
    ->name('editor.')
    ->group(function () {

        // تعديل هذا السطر ليقرأ من الـ EditorDashboardController الصحيح
        Route::get('/dashboard', [EditorDashboardController::class, 'index'])->name('dashboard');

        Route::get('/requests/create', [EquivalencyRequestController::class, 'create'])->name('requests.create');
        Route::post('/requests', [EquivalencyRequestController::class, 'store'])->name('requests.store');
        Route::get('/majors/{college}', [MajorController::class, 'index'])
            ->name('majors.index');
    });
