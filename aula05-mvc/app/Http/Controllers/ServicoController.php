<?php

namespace App\Http\Controllers;

use App\Domain\Funilaria;
use App\Domain\Revisao;
use App\Domain\Servico;
use App\Domain\TrocaOleo;

class ServicoController extends Controller
{
    /** Monta a lista de serviços (objetos de classes diferentes). */
    private function listarServicos(): array
    {
        return [
            new Revisao('Checklist de 40 itens', 3.0, 90.0, 80000, 'completa'),
            new TrocaOleo('Óleo 5W30', 1.0, 90.0, 4.0, 'sintetico'),
            new Funilaria('Porta e paralama', 4.0, 90.0, 2, true),
            new Revisao('Revisão básica', 1.0, 90.0, 40000, 'basica'),
            new Servico('Alinhamento de faróis', 1.0, 90.0),
        ];
    }

    public function index()
    {
        return view('servicos.index', ['servicos' => $this->listarServicos()]);
    }

    public function show(int $id)
    {
        $servicos = $this->listarServicos();

        if (!isset($servicos[$id - 1])) {
            abort(404);
        }

        return view('servicos.show', [
            'id' => $id,
            'servico' => $servicos[$id - 1],
        ]);
    }
}