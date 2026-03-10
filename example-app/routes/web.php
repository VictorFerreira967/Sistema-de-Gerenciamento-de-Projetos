<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoluntarioController;
use App\Http\Controllers\ProjetoController;

Route::get('/', function () {
    return redirect()->route('projetos.index');
});

Route::resource('voluntarios', VoluntarioController::class);
Route::resource('projetos', ProjetoController::class);