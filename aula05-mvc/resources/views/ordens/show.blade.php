@extends('layouts.app')

@section('titulo', 'Ordem ' . $ordem->getId())

@section('conteudo')
    <h1>Ordem nº {{ $ordem->getId() }}</h1>

    <p><strong>Status:</strong> {{ $ordem->getStatusRotulo() }} · aberta em {{ $ordem->getDataAbertura() }}</p>
    <p><strong>Cliente:</strong> {{ $ordem->getCliente()->getNome() }} ({{ $ordem->getCliente()->getTelefoneFormatado() }})</p>
    <p><strong>Veículo:</strong> {{ $ordem->getVeiculo()->getPlaca() }} · {{ $ordem->getVeiculo()->getDescricao() }}</p>

    <table>
        <thead>
            <tr><th>Tipo</th><th>O que será feito</th><th>Valor</th></tr>
        </thead>
        <tbody>
            @foreach ($ordem->getServicos() as $servico)
                <tr>
                    <td>{{ $servico->getNomeTipo() }}</td>
                    <td>{{ $servico->descricaoDetalhada() }}</td>
                    <td>R$ {{ number_format($servico->calcularValor(), 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Total:</strong> R$ {{ number_format($ordem->calcularTotal(), 2, ',', '.') }}</p>

    <p><a href="{{ route('ordens.index') }}">Voltar para a lista</a></p>
@endsection
