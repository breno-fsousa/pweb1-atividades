<?php

use App\Http\Controllers\ServicoController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\OrdemServicoController;


Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');


Route::get('/saudacao/{nome?}', function (string $nome = 'cliente') {
    return "Olá, {$nome}!";
});

Route::redirect('/inicio', '/');

Route::post('/mensagem', function () {
    return 'Mensagem recebida';
});


Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index');
Route::get('/servicos/create', [ServicoController::class, 'create'])->name('servicos.create');
Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store');
Route::get('/servicos/{id}', [ServicoController::class, 'show'])
    ->whereNumber('id')
    ->name('servicos.show');

Route::resource('ordens', OrdemServicoController::class);

Route::fallback(function () {
    return response('Essa página não existe no sistema da MotorPrime.', 404);
});