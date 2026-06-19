<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardMasyarakatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\ProgressLaporanController;
use App\Http\Controllers\ExportPdfController;
use App\Http\Controllers\ExcelController;
use Illuminate\Support\Facades\Mail;






Route::get('/', [DashboardMasyarakatController::class, 'index']);

Route::resource('laporan', LaporanController::class);


  Route::get('/dashboard-user',
    [DashboardMasyarakatController::class,'index']
)->name('dashboard-user');



Route::get('/admin/dashboard',
    [DashboardAdminController::class,'index']
)->name('admin.dashboard');

Route::get(
    '/admin/laporan',
    [AdminLaporanController::class,'index']
)->name('admin.laporan');

Route::get(
    '/admin/laporan/{id}/edit',
    [AdminLaporanController::class,'edit']
)->name('admin.laporan.edit');

Route::put(
    '/admin/laporan/{id}',
    [AdminLaporanController::class,'update']
)->name('admin.laporan.update');

Route::get(
    '/admin/progress',
    [ProgressLaporanController::class,'index']
)->name('admin.progress');

Route::get(
    '/admin/progress/create',
    [ProgressLaporanController::class,'create']
)->name('admin.progress.create');

Route::post(
    '/admin/progress',
    [ProgressLaporanController::class,'store']
)->name('admin.progress.store');

Route::get(
    '/admin/laporan/pdf',
    [ExportPdfController::class,'export']
)->name('laporan.pdf');

Route::get(
    '/admin/laporan/excel',
    [ExcelController::class,'export']
)->name('laporan.excel');

Route::post(
    '/admin/laporan/import',
    [ExcelController::class,'import']
)->name('laporan.import');

Route::get('/test-email', function () {
    Mail::raw('Test email Laravel', function ($message) {
        $message->to('emailkamu@gmail.com')
                ->subject('Test SMTP');
    });

    return 'Email terkirim';
});




Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');




});

require __DIR__.'/auth.php';