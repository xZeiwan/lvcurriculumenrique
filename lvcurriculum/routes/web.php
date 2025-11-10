<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumnoController;

Route::get('/', [AlumnoController::class, 'index'])->name('main.index');
Route::resource('alumnos', AlumnoController::class);