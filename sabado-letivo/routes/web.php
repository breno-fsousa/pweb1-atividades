<?php

use App\Domain\Oficina\Revisao;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicoController;

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'MotorPrime',
        'tema' => 'Tema 12: gestão de ordens de serviço da oficina mecânica',
    ]);
})->name('inicio');

Route::get('/sobre', function () {
    return 'MotorPrime: sistema de ordens de serviço de uma oficina mecânica';
});

Route::get('/status', function () {
    return [
        'sistema' => 'MotorPrime',
        'tema' => 'Tema 12: oficina mecânica',
        'autor' => 'Breno França de Sousa',
        'versao' => '1.0',
    ];
});

Route::get('/simular/{quantidade}', function (float $quantidade) {
    $revisao = new Revisao('Revisão básica', 90.0, 40000);
    $total = number_format($revisao->calcularValor($quantidade), 2, ',', '.');

    return "$quantidade h de {$revisao->getDescricao()} custam R$ $total";
})->where('quantidade', '[0-9]+(\.[0-9]+)?');

Route::get('/manutencao', function () {
    return response('Sistema em manutenção', 503);
});

Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index');

Route::get('/servicos/{indice}', [ServicoController::class, 'show'])
    ->whereNumber('indice')
    ->name('servicos.show');

Route::get('/servicos/json', [ServicoController::class, 'json'])->name('servicos.json');

Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index');
Route::get('/servicos/json', [ServicoController::class, 'json'])->name('servicos.json');
Route::get('/servicos/novo', [ServicoController::class, 'create'])->name('servicos.create');
Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store');
Route::get('/servicos/{indice}', [ServicoController::class, 'show'])
    ->whereNumber('indice')
    ->name('servicos.show');

// sempre por último
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});