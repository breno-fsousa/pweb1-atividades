@extends('layouts.app')

@section('titulo', 'Cadastrar serviço')

@section('conteudo')
    <h1>Cadastrar serviço</h1>

    @error('regra') <p class="erro">{{ $message }}</p> @enderror

    <form method="POST" action="{{ route('servicos.store') }}">
        @csrf

        <p>Tipo:
            <select name="tipo">
                <option value="revisao" @selected(old('tipo') === 'revisao')>Revisão</option>
                <option value="troca_oleo" @selected(old('tipo') === 'troca_oleo')>Troca de óleo</option>
                <option value="funilaria" @selected(old('tipo') === 'funilaria')>Funilaria</option>
            </select>
        </p>
        @error('tipo') <small class="erro">{{ $message }}</small> @enderror

        <p>Descrição: <input name="descricao" value="{{ old('descricao') }}"></p>
        @error('descricao') <small class="erro">{{ $message }}</small> @enderror

        <p>Valor da hora (R$): <input name="valor_hora" value="{{ old('valor_hora') }}"></p>
        @error('valor_hora') <small class="erro">{{ $message }}</small> @enderror

        <p>Detalhe (km da revisão, litros de óleo ou nº de painéis):
            <input name="detalhe" value="{{ old('detalhe') }}">
        </p>
        @error('detalhe') <small class="erro">{{ $message }}</small> @enderror

        <p><button>Cadastrar</button></p>
    </form>
@endsection