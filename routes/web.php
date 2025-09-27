<?php

use App\Http\Controllers\Homecontroller;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',[Homecontroller::class ,'homepage']);
Route::get('/about',[Homecontroller::class ,'aboutpage']);
Route::get('/Portfolio', [Homecontroller::class, 'portfoliopage']);
Route::get('/service',[Homecontroller::class ,'servicepage']);
Route::get('/contact',[Homecontroller::class ,'contactpage']);
