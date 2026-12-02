<?php

namespace App\Http\Controllers;

use App\Models\Diarista;
use Illuminate\Http\Request;

class DiaristaController extends Controller
{
    // Exibe a lista de diaristas
    public function index()
    {
        $diaristas = Diarista::orderBy('nome')->get();

        return view('diaristas.index', compact('diaristas'));
    }

    // Exibe o formulário de cadastro
    public function create()
    {
        return view('diaristas.create');
    }

    // Salva uma nova diarista
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:diaristas,email',
            'telefone' => 'required|string|max:20',
            'cidade' => 'required|string|max:100',
            'disponibilidade' => 'required|string|max:100',
            'descricao' => 'nullable|string',
        ]);

        Diarista::create($dados);

        return redirect()
            ->route('diaristas.index')
            ->with('success', 'Diarista cadastrada com sucesso!');
    }

    // Exibe o formulário de edição
    public function edit(Diarista $diarista)
    {
        return view('diaristas.edit', compact('diarista'));
    }

    // Atualiza os dados de uma diarista
    public function update(Request $request, Diarista $diarista)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:diaristas,email,' . $diarista->id,
            'telefone' => 'required|string|max:20',
            'cidade' => 'required|string|max:100',
            'disponibilidade' => 'required|string|max:100',
            'descricao' => 'nullable|string',
        ]);

        $diarista->update($dados);

        return redirect()
            ->route('diaristas.index')
            ->with('success', 'Diarista atualizada com sucesso!');
    }

    // Exclui uma diarista
    public function destroy(Diarista $diarista)
    {
        $diarista->delete();

        return redirect()
            ->route('diaristas.index')
            ->with('success', 'Diarista excluída com sucesso!');
    }
}