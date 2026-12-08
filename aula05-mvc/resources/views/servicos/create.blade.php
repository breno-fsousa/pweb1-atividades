@extends('layouts.app')

@section('titulo', 'Nova ordem')

@section('conteudo')
    <h1>Nova ordem de serviço</h1>

    @error('regra') <p class="erro">{{ $message }}</p> @enderror

    @php
        $campos = [
            'cliente_nome' => 'Nome do cliente',
            'cliente_telefone' => 'Telefone com DDD',
            'veiculo_placa' => 'Placa',
            'veiculo_marca' => 'Marca',
            'veiculo_modelo' => 'Modelo',
            'veiculo_ano' => 'Ano',
            'veiculo_km' => 'Quilometragem',
            'servico_descricao' => 'Primeiro serviço (descrição)',
            'servico_horas' => 'Horas de mão de obra (use ponto: 1.5)',
            'servico_valor_hora' => 'Valor da hora (R$)',
        ];
    @endphp

    <form method="POST" action="{{ route('ordens.store') }}">
        @csrf

        @foreach ($campos as $nome => $rotulo)
            <p>
                <label>{{ $rotulo }}
                    <input name="{{ $nome }}" value="{{ old($nome) }}">
                </label>
            </p>
            @error($nome) <p class="erro">{{ $message }}</p> @enderror
        @endforeach

        <button type="submit">Abrir ordem</button>
    </form>

    <p><a href="{{ route('ordens.index') }}">Voltar para a lista</a></p>
@endsection