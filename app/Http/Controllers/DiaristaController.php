<?php

namespace App\Http\Controllers;

use App\Models\Diarista;
use App\Models\Servico;
use App\Http\Requests\DiaristaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DiaristaController extends Controller
{
    // Exibe a lista de diaristas
public function index(Request $request)
{
    $servicos = Servico::orderBy('nome')->get();
    $servicoSelecionado = $request->integer('servico_id');

    $diaristas = Diarista::with('servicos')
        ->when($servicoSelecionado, function ($query, $servicoId) {
            $query->whereHas('servicos', function ($q) use ($servicoId) {
                $q->where('servicos.id', $servicoId);
            });
        })
        ->orderBy('nome')
        ->paginate(10)
        ->withQueryString();

    return view('diaristas.index', compact('diaristas', 'servicos', 'servicoSelecionado'));
}
    // Exibe o formulário de cadastro
    public function create()
    {
        $servicos = Servico::orderBy('nome')->get();

        return view('diaristas.create', compact('servicos'));
    }

    // Salva uma nova diarista
    public function store(DiaristaRequest $request)
    {
        $dados = $request->validated();

        // Remove 'servicos' do array da diarista para salvar apenas na tabela pivô
        $servicosSelecionados = $dados['servicos'] ?? [];
        unset($dados['servicos']);

        if ($request->hasFile('foto')) {
            $dados['foto'] = $request->file('foto')->store('diaristas', 'public');
        }

        $diarista = Diarista::create($dados);
        $diarista->servicos()->sync($servicosSelecionados);

        return redirect()
            ->route('diaristas.index')
            ->with('success', 'Diarista cadastrada com sucesso!');
    }

    // Exibe o formulário de edição
    public function edit(Diarista $diarista)
    {
        $servicos = Servico::orderBy('nome')->get();
        $diarista->load('servicos');

        return view('diaristas.edit', compact('diarista', 'servicos'));
    }

    // Atualiza os dados de uma diarista
    public function update(DiaristaRequest $request, Diarista $diarista)
    {
        $dados = $request->validated();

        $servicosSelecionados = $dados['servicos'] ?? [];
        unset($dados['servicos']);

        if ($request->hasFile('foto')) {
            // Exclui a foto anterior, se existir
            if ($diarista->foto) {
                Storage::disk('public')->delete($diarista->foto);
            }

            // Armazena a nova foto
            $dados['foto'] = $request->file('foto')->store('diaristas', 'public');
        }

        $diarista->update($dados);
        $diarista->servicos()->sync($servicosSelecionados);

        return redirect()
            ->route('diaristas.index')
            ->with('success', 'Diarista atualizada com sucesso!');
    }

    public function show(Diarista $diarista)
    {
        $diarista->load('servicos');

        return view('diaristas.show', compact('diarista'));
    }

    // Exclui uma diarista
    public function destroy(Diarista $diarista)
    {
        $this->excluirFoto($diarista);

        // O cascadeOnDelete() na migration já limpa a tabela pivô diarista_servico
        $diarista->delete();

        return redirect()
            ->route('diaristas.index')
            ->with('success', 'Diarista excluída com sucesso!');
    }

    // Metodo feito mais por conta do cão que eu passei com upload da materia do diego
    private function excluirFoto(Diarista $diarista): void
    {
        if (!$diarista->foto) {
            return;
        }

        $caminho = $diarista->foto;

        Storage::disk('public')->delete($caminho);

        $pasta = dirname($caminho);

        if ($pasta !== '.' && empty(Storage::disk('public')->files($pasta))) {
            Storage::disk('public')->deleteDirectory($pasta);
        }
    }

    // criada mais por traumas de projetos passados limpa dados fantasmas de imagens
    private function limparArmazenamentoDiaristas(): void
    {
        $disco = Storage::disk('public');

        $formatosPermitidos = [
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        // Verifica todos os arquivos da pasta diaristas
        $arquivos = $disco->allFiles('diaristas');

        foreach ($arquivos as $arquivo) {
            $caminhoCompleto = $disco->path($arquivo);

            $informacao = new \finfo(FILEINFO_MIME_TYPE);

            $tipo = $informacao->file($caminhoCompleto);

            // Remove arquivos que não sejam imagens válidas
            if (!in_array($tipo, $formatosPermitidos, true)) {
                $disco->delete($arquivo);
            }
        }

        // Verifica as subpastas, começando pelas mais profundas
        $pastas = $disco->allDirectories('diaristas');

        usort($pastas, function ($a, $b) {
            return substr_count($b, '/') <=> substr_count($a, '/');
        });

        foreach ($pastas as $pasta) {
            if (
                empty($disco->files($pasta)) &&
                empty($disco->directories($pasta))
            ) {
                $disco->deleteDirectory($pasta);
            }
        }

        // Remove a pasta principal caso também esteja vazia
        if (
            empty($disco->files('diaristas')) &&
            empty($disco->directories('diaristas'))
        ) {
            $disco->deleteDirectory('diaristas');
        }
    }
}