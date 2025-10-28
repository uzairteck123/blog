<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
// Route::get('/', function () {
//     return view('welcome');
// });

// Post Controllers

Route::get('post',[PostController::class , 'index'])->name('allpost');
Route::get('post/{id}', [PostController::class, 'show'])->name('post.show');
Route::get('post/add',[PostController::class , 'addPost'])->name('post.add');
Route::post('post/store',[PostController::class , 'storePost'])->name('post.store');
Route::get('post/edit/{id}',[PostController::class , 'editPost'])->name('post.edit');
Route::post('post/update/{id}',[PostController::class , 'updatePost'])->name('post.update');
Route::delete('post/delete/{id}',[PostController::class , 'destroyPost'])->name('post.destroy');




