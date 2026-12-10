@extends('layouts.app')

@section('titulo', $mecanico['nome'])

@section('conteudo')
    <h1>{{ $mecanico['nome'] }}</h1>

    <p><strong>Especialidade:</strong> {{ $mecanico['especialidade'] }}</p>
    <p><strong>Experiência:</strong> {{ $mecanico['anos'] }} anos</p>

    <p><a href="{{ route('mecanicos.index') }}">Voltar para a lista</a></p>
@endsection