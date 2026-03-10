<?php

namespace App\Http\Controllers;

use App\Models\Projeto;
use App\Models\Voluntario;
use Illuminate\Http\Request;

class ProjetoController extends Controller
{
    public function index()
    {
        $projetos = Projeto::with('voluntario')->get();
        return view('projetos.index', compact('projetos'));
    }

    public function create()
    {
        $voluntarios = Voluntario::all();
        return view('projetos.create', compact('voluntarios'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'data_inicio' => 'required|date',
            'status' => 'required|in:ativo,concluído,suspenso',
            'voluntario_id' => 'required|exists:voluntarios,id',
        ]);

        Projeto::create($validated);
        return redirect()->route('projetos.index')->with('success', 'Projeto cadastrado!');
    }

    public function edit(Projeto $projeto)
    {
        $voluntarios = Voluntario::all();
        return view('projetos.edit', compact('projeto', 'voluntarios'));
    }

    public function update(Request $request, Projeto $projeto)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'data_inicio' => 'required|date',
            'status' => 'required|in:ativo,concluído,suspenso',
            'voluntario_id' => 'required|exists:voluntarios,id',
        ]);

        $projeto->update($validated);
        return redirect()->route('projetos.index')->with('success', 'Projeto atualizado!');
    }

    public function destroy(Projeto $projeto)
    {
        $projeto->delete();
        return redirect()->route('projetos.index')->with('success', 'Projeto removido!');
    }
}