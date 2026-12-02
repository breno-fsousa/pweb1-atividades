@extends('layouts.app')

@section('titulo', 'Inscrição de Produtores')

@section('conteudo')

    <h2>Inscrição de Produtores</h2>

    @if (session('sucesso'))
        <p style="color: green;">
            <strong>{{ session('sucesso') }}</strong>
        </p>
    @endif

    <form action="{{ route('inscricao.store') }}" method="POST">

        @csrf

        <p>
            <label>Nome:</label><br>
            <input type="text" name="nome" value="{{ old('nome') }}">
            @error('nome')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>E-mail:</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Produto:</label><br>
            <input type="text" name="produto" value="{{ old('produto') }}">
            @error('produto')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Quantidade:</label><br>
            <input type="number" name="quantidade" value="{{ old('quantidade') }}">
            @error('quantidade')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Telefone (11 dígitos):</label><br>
            <input type="text" name="telefone" value="{{ old('telefone') }}">
            @error('telefone')
                <span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Enviar inscrição</button>

    </form>

@endsection
