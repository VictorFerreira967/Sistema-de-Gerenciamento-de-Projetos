@extends('layouts.app')

@section('content')
    <h2>Cadastrar Voluntário</h2>
    
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('voluntarios.store') }}" method="POST">
        @csrf
        <label>Nome:</label><br>
        <input type="text" name="nome" value="{{ old('nome') }}" required><br><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" value="{{ old('telefone') }}" required><br><br>

        <button type="submit">Salvar</button>
    </form>
@endsection