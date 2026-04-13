<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

// Standaard route
Route::get('/', function () {
    return redirect('/upload');
});

// Klant routes
Route::get('/upload', [TicketController::class, 'create']);
Route::post('/upload', [TicketController::class, 'store']);

// Admin routes
Route::get('/admin/tickets', [TicketController::class, 'index']);
Route::get('/admin/tickets/{ticket}/edit', [TicketController::class, 'edit']);
Route::put('/admin/tickets/{ticket}', [TicketController::class, 'update']);
Route::get('/admin/tickets/{ticket}/file', [TicketController::class, 'showFile']); 