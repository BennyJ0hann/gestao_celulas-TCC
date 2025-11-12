<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CelulaController;
use App\Http\Controllers\MembroCelulaController;
use App\Http\Controllers\ReuniaoController;
use App\Livewire\Celulas;
use App\Livewire\Membros;
use App\Livewire\Reunioes;
use App\Livewire\Avisos;
use App\Livewire\Campanhas;
use App\Livewire\Conteudos;
use App\Livewire\Dashboard;
use App\Livewire\RelatoriosPresenca;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    // Rotas para ambos os tipos de usuário
    Route::get('/celulas', Celulas::class)->name('celulas.index');
    Route::get('/reunioes', Reunioes::class)->name('reunioes.index');
    Route::get('/avisos', Avisos::class)->name('avisos.index');
    Route::get('/conteudos', Conteudos::class)->name('conteudos.index');
    Route::get('/campanhas', Campanhas::class)->name('campanhas.index');
    Route::get('/relatorios/presenca', RelatoriosPresenca::class)->name('relatorios.presenca');

    // Rotas para líderes (verificação feita no componente)
    Route::get('/membros', Membros::class)->name('membros.index');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
