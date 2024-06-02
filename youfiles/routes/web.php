<?php

use App\Http\Controllers\LocalController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect(route('files.index'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::get('/files/download/{id}', [FileController::class, 'download'])->name('files.download');
Route::get('/files/download_form/{id}', [FileController::class, 'download_form'])->name('files.download_form');
Route::get('/user/{id}', [ProfileController::class, 'show'])->name('user');
Route::put('/files/comment/{file_id}', [FileController::class, 'comment'])->name('files.comment');
Route::put('/files/comment/{file_id}/{comment_id}', [FileController::class, 'subcomment'])->name('files.subcomment');
Route::delete('/files/comment_destroy/{file_id}/{id}', [FileController::class, 'comment_destroy'])->name('files.comment_destroy');
Route::delete('/files/subcomment_destroy/{file_id}/{comment_id}/{id}', [FileController::class, 'subcomment_destroy'])->name('files.subcomment_destroy');

Route::resource('files', FileController::class)
    ->middleware(['auth', 'verified']);

Route::get('/langue/{lang}', [LocalController::class, 'setLocale'])->name('langue');
