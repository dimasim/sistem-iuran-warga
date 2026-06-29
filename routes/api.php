<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

use App\Http\Controllers\IuranController;

Route::get('/iuran/tunggakan/{tahun}', [IuranController::class, 'tunggakan']);
Route::apiResource('iuran', IuranController::class);
Route::get('/warga', function() {
    return response()->json(['data' => \App\Models\Warga::all()]);
});
