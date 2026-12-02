<?php

namespace App\Http\Controllers;

use App\Models\Diarista;
use App\Http\Requests\DiaristaRequest;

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
  public function store(DiaristaRequest $request)
{
    $dados = $request->validated();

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
   public function update(DiaristaRequest $request, Diarista $diarista)
{
    $dados = $request->validated();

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

    public function show(Diarista $diarista)
{
    return view('diaristas.show', compact('diarista'));
}
}