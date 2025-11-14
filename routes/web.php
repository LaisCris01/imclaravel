<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\imccontroller;

Route::get('/', [imccontroller::class, 'index']);
Route::post('/', [imccontroller::class, 'store'])->name("imc.store");





Route::get('/login', function (){
    return view('login.login');
});
