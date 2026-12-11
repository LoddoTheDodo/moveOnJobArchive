<?php

use App\Http\Controllers\FilterController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\ArchivedJobController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobSearchController;

Route::get('/', [FilterController::class, 'index'])->name('home');

// Route::view('/firms', 'firms')->name('firms');
// Route::view('/job', 'job')->name('job');


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/jobs/search', [JobSearchController::class, 'search'])->name('jobs.search');
Route::get('/jobs/{job}', [ArchivedJobController::class, 'show'])->name('jobs.show');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/firms', [JobSearchController::class, 'search'])->name('firms');
// Route::view('/job', 'job')->name('job');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
