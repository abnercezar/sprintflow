<?php

use App\Http\Controllers\Api\TeamMemberController;
use App\Http\Controllers\Api\SprintController;
use App\Http\Controllers\Api\SprintTaskController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('sprints', [SprintController::class, 'index'])->name('api.sprints.index');
    Route::post('sprints', [SprintController::class, 'store'])->name('api.sprints.store');
    Route::get('sprints/{sprint}', [SprintController::class, 'show'])->name('api.sprints.show');
    Route::put('sprints/{sprint}/capacities', [SprintController::class, 'updateCapacities'])->name('api.sprints.capacities.update');

    Route::get('tasks', [TaskController::class, 'index'])->name('api.tasks.index');
    Route::post('tasks', [TaskController::class, 'store'])->name('api.tasks.store');

    Route::post('sprint-tasks', [SprintTaskController::class, 'store'])->name('api.sprint-tasks.store');
    Route::put('sprint-tasks/{sprintTask}', [SprintTaskController::class, 'update'])->name('api.sprint-tasks.update');
    Route::delete('sprint-tasks/{sprintTask}', [SprintTaskController::class, 'destroy'])->name('api.sprint-tasks.destroy');

    Route::get('team-members', [TeamMemberController::class, 'index'])->name('api.team-members.index');
    Route::post('team-members', [TeamMemberController::class, 'store'])->name('api.team-members.store');
    Route::put('team-members/{user}/status', [TeamMemberController::class, 'updateStatus'])->name('api.team-members.status.update');
    Route::delete('team-members/{user}', [TeamMemberController::class, 'destroy'])->name('api.team-members.destroy');
});
