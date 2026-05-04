<?php

use App\Http\Controllers\SprintDashboardController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', SprintDashboardController::class)->name('dashboard');
    Route::get('team', TeamController::class)->name('team');
});

require __DIR__.'/settings.php';
