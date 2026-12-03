@extends('layouts.app')

@section('titulo', 'Serviço ' . $id)

@section('conteudo')
    <h1>Serviço nº {{ $id }}</h1>

    <p><strong>Tipo:</strong> {{ $servico->getNomeTipo() }}</p>
    <p><strong>Descrição:</strong> {{ $servico->getDescricao() }}</p>
    <p><strong>Detalhes:</strong> {{ $servico->descricaoDetalhada() }}</p>
    <p><strong>Horas de mão de obra:</strong> {{ number_format($servico->getHoras(), 1, ',', '.') }}</p>
    <p><strong>Valor da hora:</strong> R$ {{ number_format($servico->getValorHora(), 2, ',', '.') }}</p>
    <p><strong>Valor total:</strong> R$ {{ number_format($servico->calcularValor(), 2, ',', '.') }}</p>

    <p><a href="{{ route('servicos.index') }}">Voltar para a lista</a></p>
@endsection