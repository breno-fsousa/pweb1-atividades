
<?php

use App\Domain\Oficina\Revisao;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicoController;
use Illuminate\Http\Request;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MecanicoController;


Route::get('/status', function () {
    return [
        'sistema' => 'MotorPrime',
        'tema' => 'Tema 12: oficina mecânica',
        'autor' => 'Breno França de Sousa',
        'versao' => '1.0',
    ];
});

Route::controller(ServicoController::class)
    ->prefix('servicos')->name('servicos.')
    ->group(function () {
        Route::get('/json', 'json')->name('json');
        Route::get('/{indice}/simular/{horas?}', 'simular')
            ->whereNumber('indice')
            ->where('horas', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });

// Route::view(endereço, view, dados, status)
Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503);
Route::permanentRedirect('/catalogo', '/servicos');

Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});

Route::prefix('admin')->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

Route::permanentRedirect('/servicos/novo', '/servicos/create');

Route::resource('servicos', ServicoController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['servicos' => 'indice']);

Route::resource('mecanicos', MecanicoController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy'])
    ->parameters(['mecanicos' => 'indice']);

Route::get('/teste-cache', fn () => 'rota nova');

Route::permanentRedirect('/catalogo', '/servicos')->name('servicos.index');

// sempre por último
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});
