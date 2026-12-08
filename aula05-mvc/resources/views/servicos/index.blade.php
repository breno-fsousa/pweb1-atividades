@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <h1>Serviços</h1>

    <p><a href="{{ route('servicos.create') }}">Cadastrar novo serviço</a></p>

    <table>
        <thead>
            <tr>
                <th>Nº</th>
                <th>Tipo</th>
                <th>O que será feito</th>
                <th>Valor</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($servicos as $indice => $servico)
                <tr>
                    <td>{{ $indice + 1 }}</td>
                    <td>{{ $servico->getNomeTipo() }}</td>
                    <td>{{ $servico->descricaoDetalhada() }}</td>
                    <td>
                        R$ {{ number_format($servico->calcularValor(), 2, ',', '.') }}
                        @if ($servico->calcularValor() > 300) (Destaque) @endif
                    </td>
                    <td><a href="{{ route('servicos.show', $indice + 1) }}">Detalhes</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Nenhum serviço cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
