<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\welcome;
use App\Http\Controllers\inscription;
use App\Http\Controllers\dashboard;
use App\Http\Controllers\projects;
use App\Http\Controllers\tickets;
use App\Http\Controllers\settings;
use App\Http\Controllers\profile;

Route::get('/welcome', [welcome::class, 'index'])->name('welcome');
Route::get('/login', fn() => view('index'))->name('login');
Route::post('/login', [welcome::class, 'login'])->name('login.submit');
Route::get('/inscription', [inscription::class, 'index'])->name('inscription');
Route::post('/inscription', [inscription::class, 'store'])->name('inscription.store');

Route::middleware('auth')->group(function () {

    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');

    Route::get('/', [dashboard::class, 'index'])->name('dashboard');

    Route::get('/projects', [projects::class, 'index'])->name('projects');
    Route::post('/projects', [projects::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}', [projects::class, 'show'])->name('projects.show');
    Route::put('/projects/{project}', [projects::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [projects::class, 'destroy'])->name('projects.destroy');

    Route::get('/tickets', [tickets::class, 'index'])->name('tickets');
    Route::post('/tickets', [tickets::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [tickets::class, 'show'])->name('tickets.show');
    Route::put('/tickets/{ticket}', [tickets::class, 'update'])->name('tickets.update');
    Route::delete('/tickets/{ticket}', [tickets::class, 'destroy'])->name('tickets.destroy');

    Route::get('/profile', [profile::class, 'index'])->name('profile');
    Route::get('/settings', [settings::class, 'index'])->name('settings');
});
