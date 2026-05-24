<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskNoteController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProfileController;

// Welcome / landing page
Route::get('/', function () {
    return view('welcome');
});

// Secure public sharing of tasks (No authentication required)
Route::get('tasks/share/{token}', [TaskController::class, 'viewShared'])->name('tasks.share.view');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Settings and Custom profile preference updates (Avatar, Timezone, Theme)
    Route::get('/profile', [SettingsController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [SettingsController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); // Account deletion from Breeze

    // Categories
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

    // Tasks and Custom Actions
    Route::get('tasks/trash', [TaskController::class, 'trash'])->name('tasks.trash');
    Route::post('tasks/bulk', [TaskController::class, 'bulk'])->name('tasks.bulk');
    Route::post('tasks/reorder', [TaskController::class, 'reorder'])->name('tasks.reorder');
    Route::post('tasks/import', [TaskController::class, 'import'])->name('tasks.import');
    Route::get('tasks/{task}/export-pdf', [TaskController::class, 'exportPdf'])->name('tasks.export-pdf');
    Route::post('tasks/{task}/duplicate', [TaskController::class, 'duplicate'])->name('tasks.duplicate');
    Route::post('tasks/{task}/restore', [TaskController::class, 'restore'])->name('tasks.restore');
    Route::delete('tasks/{task}/force-delete', [TaskController::class, 'forceDelete'])->name('tasks.force-delete');
    Route::post('tasks/{task}/share', [TaskController::class, 'generateShareLink'])->name('tasks.share.generate');
    
    Route::resource('tasks', TaskController::class);

    // Reminders
    Route::get('reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('reminders/{id}/snooze', [ReminderController::class, 'snooze'])->name('reminders.snooze');
    Route::post('reminders/{id}/dismiss', [ReminderController::class, 'dismiss'])->name('reminders.dismiss');

    // Analytics
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // Notes
    Route::post('notes', [TaskNoteController::class, 'store'])->name('notes.store');
    Route::delete('notes/{id}', [TaskNoteController::class, 'destroy'])->name('notes.destroy');

    // AJAX Endpoint for real-time due browser reminders
    Route::get('api/reminders/pending', [ReminderController::class, 'getPending'])->name('reminders.pending');
});

require __DIR__.'/auth.php';
