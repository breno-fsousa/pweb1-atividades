@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>404: página não encontrada</h1>
    <p>Esse endereço não existe no MotorPrime.</p>
    <p><a href="{{ route('inicio') }}">Voltar ao início</a></p>
@endsection