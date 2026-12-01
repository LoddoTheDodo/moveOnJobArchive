<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\ArchivedJobController;

<<<<<<< HEAD
Route::get('/', function () {
    return view('welcome');
    
})->name('home');
=======
Route::get('/', [ArchivedJobController::class, "index"])->name('home');

Route::get('/jobs/{job}', [ArchivedJobController::class, 'show'])->name('jobs.show');
>>>>>>> 63186e64d3f85804270fe97d0d56151a72996330

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
Route::view('/firms', 'firms')->name('firms');
Route::view('/job', 'job')->name('job');
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
    
});

require __DIR__.'/auth.php';
