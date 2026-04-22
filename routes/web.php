<?php

use App\Http\controllers\MahasiswaContoller;
use Illuminate\support\facades\Route;

Route::get('/welcome', function (){
    return view('welcome');
});

Route::get('/mahasiswa' , [MahasiswaController::class, "index"]);
Route::get('/mahasiswa/{id}', {MahasiswaContoller::class, 'show'});
Route::get('/mahasiswa-create', {MahasiswaContoller::class, 'create'});
Route:post('/mahasiswa', {MahasiswaContoller::class, 'store'})->name{'Mahasiswa,


// Route::get      =>Get Data     =>R  =>Select
