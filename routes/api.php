<?php

use App\Http\Controllers\Api\CelulaController;
// use App\Http\Controllers\Api\MembroController; // Controller não implementado ainda
use App\Http\Controllers\Api\ReuniaoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rotas protegidas por autenticação
Route::middleware('auth:sanctum')->group(function () {
    
    // Rotas de Células
    Route::prefix('celulas')->name('celulas.')->group(function () {
        Route::get('/', [CelulaController::class, 'index'])->name('index');
        Route::post('/', [CelulaController::class, 'store'])->name('store');
        Route::get('/{id}', [CelulaController::class, 'show'])->name('show');
        Route::put('/{id}', [CelulaController::class, 'update'])->name('update');
        Route::delete('/{id}', [CelulaController::class, 'destroy'])->name('destroy');
    });

    // Rotas de Membros (desabilitadas até implementação do controller)
    // Route::prefix('membros')->name('membros.')->group(function () {
    //     Route::get('/', [MembroController::class, 'index'])->name('index');
    //     Route::post('/', [MembroController::class, 'store'])->name('store');
    //     Route::get('/{id}', [MembroController::class, 'show'])->name('show');
    //     Route::put('/{id}', [MembroController::class, 'update'])->name('update');
    //     Route::delete('/{id}', [MembroController::class, 'destroy'])->name('destroy');
    //     Route::get('/{id}/estatisticas', [MembroController::class, 'estatisticas'])->name('estatisticas');
    // });

    // Rotas de Reuniões
    Route::prefix('reunioes')->name('reunioes.')->group(function () {
        Route::get('/', [ReuniaoController::class, 'index'])->name('index');
        Route::post('/', [ReuniaoController::class, 'store'])->name('store');
        Route::get('/{id}', [ReuniaoController::class, 'show'])->name('show');
        Route::put('/{id}', [ReuniaoController::class, 'update'])->name('update');
        Route::delete('/{id}', [ReuniaoController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/presencas', [ReuniaoController::class, 'registrarPresencas'])->name('presencas');
        Route::get('/events/all', [ReuniaoController::class, 'events'])->name('events');
    });

});
