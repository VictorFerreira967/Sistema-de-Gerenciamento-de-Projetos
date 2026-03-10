@extends('layouts.app')

@section('content')
    <h2>Editar Voluntário</h2>

    <form action="{{ route('voluntarios.update', $voluntario) }}" method="POST">
        @csrf @method('PUT')
        <label>Nome:</label><br>
        <input type="text" name="nome" value="{{ $voluntario->nome }}" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" value="{{ $voluntario->email }}" required><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" value="{{ $voluntario->telefone }}" required><br><br>

        <button type="submit">Atualizar</button>
    </form>
@endsection