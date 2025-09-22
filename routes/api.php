<?php

use App\Http\Controllers\Api\v1\PemeriksaanController;
use App\Http\Controllers\Api\v1\ResepController;
use App\Http\Controllers\Api\v1\ResepObatController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\v1\AuthController;
use App\Http\Controllers\Api\v1\UserController;

Route::group([
    'prefix' => 'v1',
], function () {
    // Endpoint publik (tanpa token)
    Route::post('auth/login', [AuthController::class, 'login']);

    // Endpoint yang membutuhkan token JWT
    Route::middleware('auth:api')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/user', [AuthController::class, 'user']);

        Route::resource('pemeriksaan', PemeriksaanController::class);
        Route::get('pemeriksaan-list', [PemeriksaanController::class, 'list']);
        
        Route::resource('resep', ResepController::class);
        Route::resource('resep-obat', ResepObatController::class);
        
        Route::resource('user', UserController::class);
        Route::get('user-list', [UserController::class, 'list']);
        Route::get('apoteker-list', [UserController::class, 'apotekerList']);
        Route::get('dokter-list', [userController::class, 'dokterList']);
    });
});
