<?php

use App\Http\Controllers\PaginaController;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

use Illuminate\Support\Facades\Route;



Route::get('/servicos/{id}', function (int $id) {
    return "Detalhes do serviço número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'cliente') {
    return "Olá, {$nome}!";
});

Route::redirect('/inicio', '/');

Route::post('/mensagem', function () {
    return 'Mensagem recebida';
});

Route::get('/servicos', function () {
    $servicos = [
        ['nome' => 'Revisão básica', 'preco' => 280.0],
        ['nome' => 'Troca de óleo sintético', 'preco' => 385.0],
        ['nome' => 'Funilaria (2 painéis com pintura)', 'preco' => 1900.0],
        ['nome' => 'Alinhamento', 'preco' => 90.0],
    ];

    return view('servicos.index', ['servicos' => $servicos]);
})->name('servicos.index');

Route::fallback(function () {
    return response('Essa página não existe no sistema da MotorPrime.', 404);
});