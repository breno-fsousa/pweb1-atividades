@extends('layouts.app')

@section('titulo', 'Ordens de serviço')

@section('conteudo')
    <h1>Ordens de serviço</h1>
    <p><a href="{{ route('ordens.create') }}">Abrir nova ordem</a></p>

    <table>
        <thead>
            <tr>
                <th>Nº</th>
                <th>Cliente</th>
                <th>Veículo</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ordens as $indice => $ordem)
                <tr>
                    <td>{{ $ordem->getId() }}</td>
                    <td>{{ $ordem->getCliente()->getNome() }}</td>
                    <td>{{ $ordem->getVeiculo()->getPlaca() }} · {{ $ordem->getVeiculo()->getDescricao() }}</td>
                    <td>R$ {{ number_format($ordem->calcularTotal(), 2, ',', '.') }}</td>
                    <td>{{ $ordem->getStatusRotulo() }}</td>
                    <td>
                        <a href="{{ route('ordens.show', $indice) }}">Detalhes</a>
                        <form method="POST" action="{{ route('ordens.destroy', $indice) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Nenhuma ordem de serviço aberta.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
