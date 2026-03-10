@extends('layouts.app')

@section('content')
    <h2>Cadastrar Projeto</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projetos.store') }}" method="POST">
        @csrf
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" required></textarea><br><br>

        <label>Data de Início:</label><br>
        <input type="date" name="data_inicio" required><br><br>

        <label>Status:</label><br>
        <select name="status" required>
            <option value="ativo">Ativo</option>
            <option value="concluído">Concluído</option>
            <option value="suspenso">Suspenso</option>
        </select><br><br>

        <label>Voluntário Responsável:</label><br>
        <select name="voluntario_id" required>
            <option value="">Selecione um voluntário...</option>
            @foreach($voluntarios as $v)
                <option value="{{ $v->id }}">{{ $v->nome }}</option>
            @endforeach
        </select><br><br>

        <button type="submit">Salvar</button>
    </form>
@endsection