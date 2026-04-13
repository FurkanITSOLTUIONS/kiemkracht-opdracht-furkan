<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

// Dit zorgt ervoor dat als je de website opent, je direct naar het formulier gaat
Route::get('/', function () {
    return redirect()->route('ticket.create');
});

// De routes voor het formulier en de upload
Route::get('/upload', [TicketController::class, 'create'])->name('ticket.create');
Route::post('/upload', [TicketController::class, 'store'])->name('ticket.store');