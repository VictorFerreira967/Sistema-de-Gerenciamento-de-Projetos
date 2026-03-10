@extends('layouts.app')

@section('content')
    <h2>Editar Projeto</h2>

    <form action="{{ route('projetos.update', $projeto) }}" method="POST">
        @csrf @method('PUT')
        <label>Nome:</label><br>
        <input type="text" name="nome" value="{{ $projeto->nome }}" required><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" required>{{ $projeto->descricao }}</textarea><br><br>

        <label>Data de Início:</label><br>
        <input type="date" name="data_inicio" value="{{ $projeto->data_inicio }}" required><br><br>

        <label>Status:</label><br>
        <select name="status" required>
            <option value="ativo" {{ $projeto->status == 'ativo' ? 'selected' : '' }}>Ativo</option>
            <option value="concluído" {{ $projeto->status == 'concluído' ? 'selected' : '' }}>Concluído</option>
            <option value="suspenso" {{ $projeto->status == 'suspenso' ? 'selected' : '' }}>Suspenso</option>
        </select><br><br>

        <label>Voluntário Responsável:</label><br>
        <select name="voluntario_id" required>
            @foreach($voluntarios as $v)
                <option value="{{ $v->id }}" {{ $projeto->voluntario_id == $v->id ? 'selected' : '' }}>
                    {{ $v->nome }}
                </option>
            @endforeach
        </select><br><br>

        <button type="submit">Atualizar</button>
    </form>
@endsection