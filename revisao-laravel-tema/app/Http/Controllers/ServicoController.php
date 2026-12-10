<?php

namespace App\Http\Controllers;

use App\Domain\Oficina\Funilaria;
use App\Domain\Oficina\Revisao;
use App\Domain\Oficina\Servico;
use App\Domain\Oficina\TrocaOleo;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ServicoController extends Controller
{
    // Cria o objeto da filha certa a partir de um array de dados.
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

        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('servicos', [])
        );

        return array_merge($fixos, $cadastrados);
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

    public function json()
    {
        $dados = array_map(fn ($servico) => $servico->paraArray(), $this->itens());

        return response()->json($dados);
    }

    public function create()
    {
        return view('servicos.create');
    }

        public function simular(Request $request, int $indice, float $horas = 1)
    {
        $servico = $this->itens()[$indice] ?? abort(404);

        try {
            $total = $servico->calcularValor($horas);
        } catch (InvalidArgumentException $e) {
            abort(422, $e->getMessage());
        }

        if ($request->query('formato') === 'json') {
            return response()->json([
                'servico' => $servico->getDescricao(),
                'horas' => $horas,
                'total' => $total,
            ]);
        }

        return view('servicos.simular', compact('servico', 'horas', 'total'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:revisao,troca_oleo,funilaria',
            'descricao' => 'required|min:3',
            'valor_hora' => 'required|numeric',
            'detalhe' => 'required|numeric',
        ]);

        try {
            $servico = $this->criar($dados); // a classe confere a regra de negócio
        } catch (InvalidArgumentException $e) {
            // a classe recusou: volta com a mensagem e o que foi digitado
            return back()->withErrors(['regra' => $e->getMessage()])->withInput();
        }

        session()->push('servicos', $dados); // guarda os DADOS, não o objeto

        return redirect()->route('servicos.index')
            ->with('sucesso', "{$servico->getDescricao()} cadastrado!");
    }
}