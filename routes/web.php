<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\GamerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/home', [HomeController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/community', [CommunityController::class, 'index']);
Route::get('/download', [DownloadController::class, 'index']);
Route::get('/support', [SupportController::class, 'index']);
Route::get('/gamers',[GamerController::class,'index'])->name('gamers.index');
Route::get('/gamers/create',[GamerController::class,'create'])->name('gamers.create');
Route::post('/gamers',[GamerController::class,'store'])->name('gamers.store');
Route::get('/gamers/{id}/edit', [GamerController::class, 'edit'])->name('gamers.edit');
Route::put('/gamers/{id}', [GamerController::class, 'update'])->name('gamers.update');
Route::delete('/gamers/{id}', [GamerController::class, 'destroy'])->name('gamers.destroy');
