<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudiantesController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/Estudiantes',[EstudiantesController::class,'index']);

Route::get('/Estudiantes/{id}', [EstudiantesController::class,'show']); 

Route::post('/Estudiantes', [EstudiantesController::class,'store']);

Route::put('/Estudiantes/{id}', [EstudiantesController::class,'update']);

Route::patch('/Estudiantes/{id}', [EstudiantesController::class,'updatePartial']);

Route::delete('/Estudiantes/{id}', [EstudiantesController::class,'destroy']);

