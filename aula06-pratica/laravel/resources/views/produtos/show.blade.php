@extends('layouts.app')

@section('titulo', 'Detalhes do Produto')

@section('conteudo')

    <h2>Detalhes do Produto</h2>

    <p><strong>Nome:</strong> {{ $produto['nome'] }}</p>

    <p>
        <strong>Preço:</strong>
        R$ {{ number_format($produto['preco'], 2, ',', '.') }}
    </p>

    <p><strong>Categoria:</strong> {{ $produto['categoria'] }}</p>

    <p>
        <strong>Estoque:</strong>

        @if ($produto['estoque'] == 0)
            Esgotado
        @else
            {{ $produto['estoque'] }} unidades
        @endif
    </p>

    <a href="{{ route('produtos') }}">Voltar para produtos</a>

@endsection
