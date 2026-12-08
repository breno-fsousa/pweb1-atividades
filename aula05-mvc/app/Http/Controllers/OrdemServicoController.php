<?php

namespace App\Http\Controllers;


use App\Domain\Cliente;
use App\Domain\OrdemServico;
use App\Domain\Servico;
use App\Domain\Veiculo;
use Exception;
use Illuminate\Http\Request; 

class OrdemServicoController extends Controller
{
        public function index()
    {
        return view('ordens.index', ['ordens' => session('ordens', [])]);
    }

    public function create()
    {
        return view('ordens.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'cliente_nome' => 'required|min:3',
            'cliente_telefone' => 'required',
            'veiculo_placa' => 'required',
            'veiculo_marca' => 'required',
            'veiculo_modelo' => 'required',
            'veiculo_ano' => 'required|integer',
            'veiculo_km' => 'required|integer|min:0',
            'servico_descricao' => 'required|min:3',
            'servico_horas' => 'required|numeric|min:0.5|max:40',
            'servico_valor_hora' => 'required|numeric|min:0.01',
        ]);

        // As classes do trabalho de OO também têm regras (placa, telefone etc.).
        try {
            $cliente = new Cliente($dados['cliente_nome'], $dados['cliente_telefone']);
            $veiculo = new Veiculo(
                $dados['veiculo_placa'],
                $dados['veiculo_marca'],
                $dados['veiculo_modelo'],
                (int) $dados['veiculo_ano'],
                (int) $dados['veiculo_km']
            );
            $id = (int) session('ultimo_id', 0) + 1;
            $ordem = new OrdemServico($id, $cliente, $veiculo);
            $ordem->adicionarServico(new Servico(
                $dados['servico_descricao'],
                (float) $dados['servico_horas'],
                (float) $dados['servico_valor_hora']
            ));
        } catch (Exception $e) {
            return back()->withInput()->withErrors(['regra' => $e->getMessage()]);
        }

        session(['ultimo_id' => $id]);
        session()->push('ordens', $ordem);

        return redirect()->route('ordens.index')
            ->with('sucesso', 'Ordem de serviço aberta!');
    }

    public function show(string $id)
    {
        $ordens = session('ordens', []);

        if (!ctype_digit($id) || !isset($ordens[(int) $id])) {
            abort(404);
        }

        return view('ordens.show', ['ordem' => $ordens[(int) $id]]);
    }

    public function destroy(string $id)
    {
        $ordens = session('ordens', []);

        if (!ctype_digit($id) || !isset($ordens[(int) $id])) {
            abort(404);
        }

        unset($ordens[(int) $id]);
        session(['ordens' => array_values($ordens)]);

        return redirect()->route('ordens.index')
            ->with('sucesso', 'Ordem de serviço excluída.');
    }
}
