@extends('layouts.app')

@section('titulo', $servico->getDescricao())

@section('conteudo')
    <h1>{{ $servico->getDescricao() }}</h1>
    <p><strong>Tipo:</strong> {{ $servico->tipo() }}</p>
    <p><strong>Valor da hora:</strong> R$ {{ number_format($servico->getValorHora(), 2, ',', '.') }}</p>

    <table>
        <thead>
            <tr><th>Horas de mão de obra</th><th>Valor total</th></tr>
        </thead>
        <tbody>
            @foreach ([1, 2, 5] as $horas)
                <tr>
                    <td>{{ $horas }} h</td>
                    <td>R$ {{ number_format($servico->calcularValor($horas), 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Dados do objeto</h2>
    <ul>
        @foreach ($servico->paraArray() as $chave => $valor)
            <li>{{ $chave }}: {{ $valor }}</li>
        @endforeach
    </ul>

        <h3>Simular</h3>
    <ul>
        @foreach ([1, 2, 5] as $quantidade)
            <li>
                <a href="{{ route('servicos.simular', ['indice' => $indice, 'horas' => $quantidade]) }}">
                    Simular {{ $quantidade }} h
                </a>
            </li>
        @endforeach
    </ul>

    <a href="{{ route('servicos.show', $indice) }}">{{ $servico->getDescricao() }}</a> ({{ $servico->tipo() }}):
@endsection