@extends('layouts.app')

@section('titulo', 'Sobre')

@section('conteudo')
    <h1>Sobre o MotorPrime</h1>
    <p>Sistema para controlar as ordens de serviço de uma oficina mecânica: revisão, troca de óleo e funilaria, com o cálculo do valor de cada serviço.</p>
    <p><strong>Versão:</strong> {{ $versao }}</p>
@endsection