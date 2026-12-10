@extends('layouts.app')

@section('titulo', 'Ajuda')

@section('conteudo')
    <h1>Ajuda do painel</h1>
    <p>Este painel mostra quantos serviços foram cadastrados pelo formulário nesta sessão e quantos há de cada tipo.</p>
    <p>O botão "Limpar cadastros" apaga só os serviços cadastrados. Os três serviços fixos da lista continuam.</p>
    <p><a href="{{ route('admin.painel') }}">Voltar ao painel</a></p>
@endsection