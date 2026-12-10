<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function painel()
    {
        $cadastrados = session('servicos', []);
        $porTipo = array_count_values(array_column($cadastrados, 'tipo'));
        $rotulos = [
            'revisao' => 'Revisão',
            'troca_oleo' => 'Troca de óleo',
            'funilaria' => 'Funilaria',
        ];

        return view('admin.painel', compact('cadastrados', 'porTipo', 'rotulos'));
    }

    public function limpar()
    {
        session()->forget('servicos');

        return redirect()->route('admin.painel')->with('sucesso', 'Cadastros apagados.');
    }
}