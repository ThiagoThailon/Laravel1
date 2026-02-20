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

    Route::post('/tarefas', [TarefaController::class, 'store'])
        ->name('tarefas.store');
           
    Route::get('/tasks', [TarefaController::class, 'index']);
         })->name('tasks');
    
    


require __DIR__.'/settings.php';
