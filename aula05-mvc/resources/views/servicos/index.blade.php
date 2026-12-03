@extends('layouts.app')

@section('titulo', 'Serviços')

@section('conteudo')
    <h1>Serviços</h1>

    <table>
        <thead>
            <tr>
                <th>Serviço</th>
                <th>Preço</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($servicos as $servico)
                <tr>
                    <td>{{ $servico['nome'] }}</td>
                    <td>R$ {{ number_format($servico['preco'], 2, ',', '.') }}</td>
                    <td>@if ($servico['preco'] > 300) Destaque @endif</td>
                </tr>
            @empty
                <tr><td colspan="3">Nenhum serviço cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection