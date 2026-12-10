@extends('layouts.app')

@section('titulo', 'Simulação')

@section('conteudo')
    <h1>Simulação: {{ $servico->getDescricao() }}</h1>

    <p><strong>Tipo:</strong> {{ $servico->tipo() }}</p>
    <p><strong>Horas de mão de obra:</strong> {{ $horas }} h</p>
    <p><strong>Total:</strong> R$ {{ number_format($total, 2, ',', '.') }}</p>

    <p><a href="{{ route('servicos.index') }}">Voltar para a lista</a></p>
@endsection