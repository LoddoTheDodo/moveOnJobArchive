<?php

use App\Http\Controllers\ArchivedJobController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', [ArchivedJobController::class, 'index'])->name('home');
Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/', [ArchivedJobController::class, "index"])->name('home');

Route::get('/jobs/{job}', [ArchivedJobController::class, 'show'])->name('jobs.show');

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
