<?php


use App\Http\Controllers\FakultasController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\ProdisController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/fakultas', [FakultasController::class,'index']);
Route::get('/prodi', [ProdisController::class,'index']);
Route::get('/mahasiswa', [MahasiswaController::class,'index']);

//Untuk menyimpan data pakai post
Route::post('fakultas', [FakultasController::class,'store']);
Route::post('prodi', [ProdisController::class,'store']);
Route::post('mahasiswa', [MahasiswaController::class,'store']);

//Untuk mengupdate data pakai patch
Route::patch('fakultas/{id}', [FakultasController::class,'update']);
Route::patch('prodi/{id}', [ProdisController::class,'update']);
Route::patch('mahasiswa/{id}', [MahasiswaController::class,'update']);

//Untuk menghapus data pakai delete
Route::delete('mahasiswa/{id}', [MahasiswaController::class,'destroy']);
Route::delete('prodi/{id}', [ProdisController::class,'destroy']);
Route::delete('fakultas/{id}', [FakultasController::class,'destroy']);

//Untuk autentikasi
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);