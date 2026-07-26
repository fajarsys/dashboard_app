<?php

use App\Http\Controllers\MaterialController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (Hermes Write Endpoint)
|--------------------------------------------------------------------------
| Endpoint ini diakses oleh Hermes (AI agent) untuk menulis materi baru.
| Keamanan bergantung pada Tailscale zero-trust network (tanpa auth aplikasi).
*/

Route::post('/materi/{module:slug}', [MaterialController::class, 'store'])
    ->name('api.materi.store');
