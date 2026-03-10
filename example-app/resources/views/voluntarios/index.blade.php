@extends('layouts.app')

@section('content')
    <h2>Voluntários</h2>
    <a href="{{ route('voluntarios.create') }}">Novo Voluntário</a>

    <table>
        <tr>
            <th>ID</th> <th>Nome</th> <th>E-mail</th> <th>Telefone</th> <th>Ações</th>
        </tr>
        @foreach($voluntarios as $v)
        <tr>
            <td>{{ $v->id }}</td>
            <td>{{ $v->nome }}</td>
            <td>{{ $v->email }}</td>
            <td>{{ $v->telefone }}</td>
            <td>
                <a href="{{ route('voluntarios.edit', $v) }}">Editar</a>
                <form action="{{ route('voluntarios.destroy', $v) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit">Excluir</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection