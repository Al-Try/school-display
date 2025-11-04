<?php
use App\Http\Controllers\Admin\DisplayController;

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('announcements', AnnouncementController::class);
    Route::resource('videos', VideoController::class);
    Route::resource('organizations', OrganizationController::class);
    Route::resource('running-texts', RunningTextController::class);
    Route::get('settings', [SettingController::class,'index'])->name('settings.index');
    Route::post('settings', [SettingController::class,'update'])->name('settings.update');
});

// 🔹 Tambahkan ini:
Route::get('/', [DisplayController::class, 'index'])->name('home');

// 🔹 Sudah ada ini:
Route::get('/display', [DisplayController::class, 'index'])->name('display.index');
