<?php

namespace App\Http\Controllers;

use App\Models\Voluntario;
use Illuminate\Http\Request;

class VoluntarioController extends Controller
{
    public function index()
    {
        $voluntarios = Voluntario::all();
        return view('voluntarios.index', compact('voluntarios'));
    }

    public function create()
    {
        return view('voluntarios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:voluntarios,email',
            'telefone' => 'required|string|max:20',
        ]);

        Voluntario::create($validated);
        return redirect()->route('voluntarios.index')->with('success', 'Voluntário cadastrado com sucesso!');
    }

    public function edit(Voluntario $voluntario)
    {
        return view('voluntarios.edit', compact('voluntario'));
    }

    public function update(Request $request, Voluntario $voluntario)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:voluntarios,email,' . $voluntario->id,
            'telefone' => 'required|string|max:20',
        ]);

        $voluntario->update($validated);
        return redirect()->route('voluntarios.index')->with('success', 'Voluntário atualizado!');
    }

    public function destroy(Voluntario $voluntario)
    {
        $voluntario->delete();
        return redirect()->route('voluntarios.index')->with('success', 'Voluntário removido!');
    }
}