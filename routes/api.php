<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Tareas;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\CategoriaController;
use App\Models\Categorias;


Route::apiResource('tareas', TareaController::class);

Route::apiResource('categorias', CategoriaController::class);
