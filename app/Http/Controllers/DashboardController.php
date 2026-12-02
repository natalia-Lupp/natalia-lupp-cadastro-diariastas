<?php

namespace App\Http\Controllers;

use App\Models\Diarista;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDiaristas = Diarista::count();

        // Ajuste 'servico' para o nome exato da coluna no seu banco
        $servicoMaisRequisitado = Diarista::select('servico', DB::raw('COUNT(*) as total'))
            ->whereNotNull('servico')
            ->where('servico', '!=', '')
            ->groupBy('servico')
            ->orderByDesc('total')
            ->first();

        // Ajuste 'valor_diaria' para o nome exato da coluna numérica no seu banco
        $mediaSalarial = Diarista::avg('valor_diaria') ?? 0;

       return view('diaristas.dashboard', [
    'totalDiaristas' => $totalDiaristas,
    'servicoMaisRequisitado' => $servicoMaisRequisitado?->servico ?? 'Sem dados ainda',
    'totalServicoMaisRequisitado' => $servicoMaisRequisitado?->total ?? 0,
    'mediaSalarial' => $mediaSalarial,
]);
    }
}