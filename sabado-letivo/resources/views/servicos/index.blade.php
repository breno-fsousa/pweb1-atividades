@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <h1>Serviços da oficina</h1>

    <ul>
        @forelse ($servicos as $indice => $servico)
            <li>
                {{ $servico->getDescricao() }} ({{ $servico->tipo() }}):
                2 h custam R$ {{ number_format($servico->calcularValor(2), 2, ',', '.') }}
            </li>
        @empty
            <li>Nenhum serviço cadastrado.</li>
        @endforelse
    </ul>
@endsection