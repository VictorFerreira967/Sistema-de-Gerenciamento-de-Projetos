@extends('layouts.app')

@section('content')
    <h2>Projetos</h2>
    <a href="{{ route('projetos.create') }}">Novo Projeto</a>

    <table>
        <tr>
            <th>ID</th> <th>Nome</th> <th>Data Início</th> <th>Status</th> <th>Responsável</th> <th>Ações</th>
        </tr>
        @foreach($projetos as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->nome }}</td>
            <td>{{ $p->data_inicio }}</td>
            <td>{{ ucfirst($p->status) }}</td>
            <td>{{ $p->voluntario->nome ?? 'Sem responsável' }}</td>
            <td>
                <a href="{{ route('projetos.edit', $p) }}">Editar</a>
                <form action="{{ route('projetos.destroy', $p) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection