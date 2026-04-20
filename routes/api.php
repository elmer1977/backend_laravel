<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ColorController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
/*
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
*/

// register -- post
Route::post('register', [ColorController::class, 'register']);
// login -- post
Route::post('login', [ColorController::class, 'login']);
// logout -- post
Route::post('logout', [ColorController::class, 'logout']);
// create -- post
Route::post('color', [ColorController::class, 'create']);
// read -- get
Route::get('color', [ColorController::class, 'read']);
// read(id) -- get
Route::get('color_api/{id}', [ColorController::class, 'read_id']);
// delete -- delete
Route::delete('color_api', [ColorController::class, 'delete']);
// update -- put
Route::put('color_api', [ColorController::class, 'update']);