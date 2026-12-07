<?php

namespace App\Http\Controllers;

use App\Domain\Funilaria;
use App\Domain\Revisao;
use App\Domain\Servico;
use App\Domain\TrocaOleo;
use Illuminate\Http\Request;

class ServicoController extends Controller
{
    /** Monta a lista de serviços fixos (objetos de classes diferentes). */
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

    /** Serviços fixos + os cadastrados pelo formulário (guardados na sessão). */
       /** Serviços fixos + os cadastrados pelo formulário (guardados na sessão como arrays). */
    private function todosServicos(): array
    {
        $cadastrados = array_map(
            fn (array $dados) => Servico::deArray($dados),
            session('cadastrados', [])
        );

        return array_merge($this->listarServicos(), $cadastrados);
    }

    public function index()
    {
        return view('servicos.index', ['servicos' => $this->todosServicos()]);
    }

    public function show(int $id)
    {
        $servicos = $this->todosServicos();

        if (!isset($servicos[$id - 1])) {
            abort(404);
        }

        return view('servicos.show', [
            'id' => $id,
            'servico' => $servicos[$id - 1],
        ]);
    }

    public function create()
    {
        return view('servicos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'descricao' => 'required|min:3',
            'horas' => 'required|numeric|min:0.5|max:40',
            'valor_hora' => 'required|numeric|min:0.01',
        ]);

        // cria um objeto da classe do trabalho de OO com os dados já validados
        $servico = new Servico($dados['descricao'], (float) $dados['horas'], (float) $dados['valor_hora']);

                // o objeto valida as regras do domínio; na sessão guardamos só os dados
        $servico = new Servico($dados['descricao'], (float) $dados['horas'], (float) $dados['valor_hora']);

        session()->push('cadastrados', $servico->paraArray());

        return redirect()->route('servicos.index')
            ->with('sucesso', 'Serviço cadastrado!');
    }
}