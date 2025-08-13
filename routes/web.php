<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SensorController;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get("/", [AuthController::class, "index"])->name('login')->middleware("guest");
Route::post("/login", [AuthController::class, "authenticate"])->name('login.action');
Route::post("/logout", [AuthController::class, "logout"]);
Route::get("/home", [SensorController::class, "index"])->middleware("auth");
//menampilkan data
Route::get("/log", [ProdukController::class, "index"]);