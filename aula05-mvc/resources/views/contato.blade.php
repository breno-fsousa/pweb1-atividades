@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato</h1>
    <p>Oficina MotorPrime, Boa Viagem, CE. E-mail: contato@motorprime.exemplo</p>
    <p><a href="{{ route('sobre') }}">Sobre o sistema</a></p>
@endsection