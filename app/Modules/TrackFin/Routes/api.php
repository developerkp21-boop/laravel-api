<?php

use Illuminate\Support\Facades\Route;
use App\Modules\TrackFin\Controllers\AuthController;

// Route::get('/ping', function () {
//     return response()->json([
//         'project' => 'TrackFin',
//         'message' => 'Module route working'
//     ]);
// });

Route::get('/ping', [AuthController::class, 'index']);