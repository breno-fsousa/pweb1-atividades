@extends('layouts.app')

@section('titulo', 'Mecânicos')

@section('conteudo')
    <h1>Mecânicos da oficina</h1>

    <ul>
        @forelse ($mecanicos as $indice => $mecanico)
            <li>
                <a href="{{ route('mecanicos.show', $indice) }}">{{ $mecanico['nome'] }}</a>
                ({{ $mecanico['especialidade'] }})
            </li>
        @empty
            <li>Nenhum mecânico cadastrado.</li>
        @endforelse
    </ul>
@endsection