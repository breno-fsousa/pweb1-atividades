@extends('layouts.app')

@section('titulo', 'Novo serviço')

@section('conteudo')
    <h1>Novo serviço</h1>

    <form method="POST" action="{{ route('servicos.store') }}">
        @csrf

        <p>
            <label>Descrição
                <input name="descricao" value="{{ old('descricao') }}">
            </label>
        </p>
        @error('descricao') <p class="erro">{{ $message }}</p> @enderror

        <p>
            <label>Horas de mão de obra
                <input name="horas" value="{{ old('horas') }}">
            </label>
        </p>
        @error('horas') <p class="erro">{{ $message }}</p> @enderror

        <p>
            <label>Valor da hora (R$)
                <input name="valor_hora" value="{{ old('valor_hora') }}">
            </label>
        </p>
        @error('valor_hora') <p class="erro">{{ $message }}</p> @enderror

        <button type="submit">Cadastrar</button>
    </form>

    <p><a href="{{ route('servicos.index') }}">Voltar para a lista</a></p>
@endsection