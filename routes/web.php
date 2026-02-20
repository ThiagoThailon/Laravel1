<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\TarefaController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware(['auth', 'verified'])->group(function(){

    Route::post('/criar-tarefa', [TarefaController::class, 'store'])
        ->name('tarefas.store');
           
    Route::get('/tarefas', [TarefaController::class, 'index']);
         })->name('tarefas.index');
    
    


require __DIR__.'/settings.php';
