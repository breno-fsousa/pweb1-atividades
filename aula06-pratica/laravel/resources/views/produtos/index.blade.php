@extends('layouts.app')

@section('titulo', 'Lista de Produtos')

@section('conteudo')

    <h2>Produtos da Feira</h2>

    <p>Quantidade de produtos: {{ count($produtos) }}</p>

    <ul>
        @forelse ($produtos as $produto)
            <li>
                <strong>{{ $produto['nome'] }}</strong> -

                R$ {{ number_format($produto['preco'], 2, ',', '.') }}

                @if ($produto['estoque'] == 0)
                    - <strong>Esgotado</strong>
                @else
                    - Estoque: {{ $produto['estoque'] }} unidades
                @endif

                <br>

                <a href="{{ route('produtos.show', $produto['id']) }}">
                    Ver detalhes
                </a>
            </li>
        @empty
            <li>Nenhum produto encontrado.</li>
        @endforelse
    </ul>

@endsection
