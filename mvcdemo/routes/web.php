<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products',[ProductController::class,'index'])->name('products');

Route::get('/form',[ProductController::class,'create'])->name('createform');  ///form

Route::post('/submit',[ProductController::class,'submit'])->name('submitform');
Route::get('/edit/{id}',[ProductController::class,'edit'])->name('editform');
Route::put('/update/{id}',[ProductController::class,'update'])->name('updateform');
Route::get('/delete/{id}',[ProductController::class,'delete'])->name('deleteform'); 
