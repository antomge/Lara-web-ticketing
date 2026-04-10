<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\tickets;

// POST /api/tickets → crée un ticket via fetch (JSON)
Route::post('/tickets', [tickets::class, 'storeApi'])->middleware('web')->name('api.tickets.store');
