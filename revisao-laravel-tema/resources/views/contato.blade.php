@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato</h1>

    <form method="POST" action="{{ route('contato') }}">
        @csrf

        <p>Mensagem: <input name="mensagem" value="{{ old('mensagem') }}"></p>
        @error('mensagem') <small class="erro">{{ $message }}</small> @enderror

        <p><button>Enviar</button></p>
    </form>
@endsection