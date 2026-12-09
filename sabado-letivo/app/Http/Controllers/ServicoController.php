<?php

namespace App\Http\Controllers;

use App\Domain\Oficina\Funilaria;
use App\Domain\Oficina\Revisao;
use App\Domain\Oficina\Servico;
use App\Domain\Oficina\TrocaOleo;

class ServicoController extends Controller
{
    // Cria o objeto da filha certa a partir de um array de dados.
    // É usado aqui e no cadastro do R08.
    private function criar(array $dados): Servico
    {
        return match ($dados['tipo']) {
            'revisao' => new Revisao($dados['descricao'], (float) $dados['valor_hora'], (int) $dados['detalhe']),
            'troca_oleo' => new TrocaOleo($dados['descricao'], (float) $dados['valor_hora'], (float) $dados['detalhe']),
            'funilaria' => new Funilaria($dados['descricao'], (float) $dados['valor_hora'], (int) $dados['detalhe']),
        };
    }

    private function itens(): array
    {
        $fixos = [
            new Revisao('Revisão básica', 90.0, 40000),
            new TrocaOleo('Óleo 5W30', 90.0, 4.0),
            new Funilaria('Porta e paralama', 90.0, 2),
        ];

        // Os cadastrados no R08 ficam na sessão como arrays de dados.
        // Aqui cada array volta a ser um objeto.
        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('servicos', [])
        );

        return array_merge($fixos, $cadastrados);
    }

        public function json()
    {
        $dados = array_map(fn ($servico) => $servico->paraArray(), $this->itens());

        return response()->json($dados);
    }

    public function index()
    {
        return view('servicos.index', ['servicos' => $this->itens()]);
    }

        public function show(int $indice)
    {
        $itens = $this->itens();

        if (!isset($itens[$indice])) {
            abort(404);
        }

        return view('servicos.show', [
            'indice' => $indice,
            'servico' => $itens[$indice],
        ]);
    }
}