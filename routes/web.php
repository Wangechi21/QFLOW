<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\AdminController;

// ── Home — splash screen ──────────────────────────
Route::get('/', function () {
    return view('queue.welcome');
});

// ── Customer pages ────────────────────────────────
Route::get('/join', [QueueController::class, 'joinPage'])
    ->name('queue.join');

Route::get('/ticket/{ticketNumber}', [QueueController::class, 'ticketPage'])
    ->name('queue.ticket');

Route::get('/display', [QueueController::class, 'displayBoard'])
    ->name('queue.display');

Route::get('/kiosk', [QueueController::class, 'kioskPage'])
    ->name('queue.kiosk');

Route::get('/poster', function () {
    $url = url('/');
    return view('queue.poster', compact('url'));
})->name('queue.poster');

// ── Customer API ──────────────────────────────────
Route::prefix('api/queue')->group(function () {
    Route::post('/join', [QueueController::class, 'join'])
        ->name('api.queue.join');
    Route::get('/status', [QueueController::class, 'status'])
        ->name('api.queue.status');
    Route::get('/ticket/{ticketNumber}/status', [QueueController::class, 'ticketStatus'])
        ->name('api.ticket.status');
    Route::post('/call-next/{counterId}', [QueueController::class, 'callNext'])
        ->name('api.queue.callnext');
    Route::post('/serve/{ticketId}', [QueueController::class, 'markServing'])
        ->name('api.queue.serve');
    Route::post('/done/{ticketId}', [QueueController::class, 'markDone'])
        ->name('api.queue.done');
    Route::post('/noshow/{ticketId}', [QueueController::class, 'markNoShow'])
        ->name('api.queue.noshow');
});

// ── Admin pages ───────────────────────────────────
Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
    Route::get('/counter/{id}', [AdminController::class, 'counterView'])
        ->name('admin.counter');
});

// ── Admin API ─────────────────────────────────────
Route::prefix('api/admin')->group(function () {
    Route::get('/stats', [AdminController::class, 'stats'])
        ->name('api.admin.stats');
    Route::get('/tickets', [AdminController::class, 'tickets'])
        ->name('api.admin.tickets');
    Route::post('/counter/{id}/toggle', [AdminController::class, 'toggleCounter'])
        ->name('api.admin.counter.toggle');
    Route::post('/run-ai', [AdminController::class, 'runAi'])
        ->name('api.admin.runai');
    Route::get('/forecast', [AdminController::class, 'forecast'])
        ->name('api.admin.forecast');
});