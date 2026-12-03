<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/sobre', function () {
    return view('sobre');
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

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