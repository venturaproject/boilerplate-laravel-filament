<?php

declare(strict_types=1);

use App\Infrastructure\Http\Controllers\ShowAvatarController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => to_route('filament.admin.pages.dashboard'));
Route::get('/login', fn() => redirect('/admin/login'))->name('login');

Route::get('/admin/avatars/{filename}', ShowAvatarController::class)
    ->middleware(['web', 'auth'])
    ->name('admin.avatars.show');
