<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\Authcontroller;
use App\Http\Controllers\api\ProfileController;
Route::options('{any}', function () {
  return response()->json([], 200);
})->where('any', '.*');

// Route::get('/ping', function () {
//     return response()->json(['status' => 'ok']);
// });

Route::post('/register', [Authcontroller::class, 'register']);
Route::post('/login', [Authcontroller::class, 'login']);

Route::middleware('auth:api')->group(function () {
  Route::apiResource('/profile', ProfileController::class);
});

// trackfin routes improt
Route::prefix('trackfin')->group(function () {
    require app_path('Modules/TrackFin/Routes/api.php');
});


