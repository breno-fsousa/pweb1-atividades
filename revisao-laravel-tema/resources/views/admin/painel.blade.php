@extends('layouts.app')

@section('titulo', 'Painel')

@section('conteudo')
    <h1>Painel administrativo</h1>

    <p>Serviços cadastrados nesta sessão: <strong>{{ count($cadastrados) }}</strong></p>

    <ul>
        @forelse ($porTipo as $tipo => $quantidade)
            <li>{{ $rotulos[$tipo] ?? $tipo }}: {{ $quantidade }}</li>
        @empty
            <li>Nenhum serviço cadastrado.</li>
        @endforelse
    </ul>

    <form method="POST" action="{{ route('admin.limpar') }}">
        @csrf
        <button type="submit">Limpar cadastros</button>
    </form>

    <p><a href="{{ route('admin.ajuda') }}">Ajuda</a></p>
@endsection