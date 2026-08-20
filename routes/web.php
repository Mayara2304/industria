<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SetorController;
use App\Http\Controllers\FuncionarioController;
 
Route::get('/', function () {
    return view('welcome');
 
});
 
Route::get('/setores', [FuncionarioController::class, 'index'])->name('Funcionario.index');
Route::get('/setores/criar', [FuncionarioController::class, 'criar'])->name('Funcionario.criar');
Route::patch('/setores/{id}/status', [FuncionarioController::class, 'criar'])->name('Funcionario.ativar-desativar');
Route::resource('funcionarios', FuncionarioController::class);
Route::resource('setores', FuncionarioController::class);