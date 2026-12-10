<?php

namespace App\Http\Controllers;

class MecanicoController extends Controller
{
    private function mecanicos(): array
    {
        return [
            ['nome' => 'Carlos Silva', 'especialidade' => 'Motor e suspensão', 'anos' => 12],
            ['nome' => 'Marcos Lima', 'especialidade' => 'Funilaria e pintura', 'anos' => 8],
            ['nome' => 'Ana Rocha', 'especialidade' => 'Elétrica e injeção eletrônica', 'anos' => 5],
            ['nome' => 'João Pereira', 'especialidade' => 'Revisão e troca de óleo', 'anos' => 3],
        ];
    }

    public function index()
    {
        return view('mecanicos.index', ['mecanicos' => $this->mecanicos()]);
    }

    public function show(int $indice)
    {
        $mecanicos = $this->mecanicos();

        if (!isset($mecanicos[$indice])) {
            abort(404);
        }

        return view('mecanicos.show', [
            'indice' => $indice,
            'mecanico' => $mecanicos[$indice],
        ]);
    }
}