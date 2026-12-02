@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        @media (min-width: 768px) {
            .dashboard-cards-row {
                display: flex;
                flex-direction: row;
                align-items: stretch;
                gap: 20px;
            }
            .dashboard-card-item {
                flex: 1 1 0%;
            }
        }
    </style>

    <div class="space-y-6">
        {{-- Mensagem de feedback --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Cabeçalho + Botões de ação --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-sm text-gray-500">Resumo geral das diaristas cadastradas</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('diaristas.index') }}"
                    class="inline-flex items-center gap-2 bg-white hover:bg-pink-100 text-pink-700 px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition"
                >
                    Lista de diaristas
                </a>

                <a
                    href="{{ route('diaristas.create') }}"
                    class="inline-flex items-center gap-2 bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition"
                >
                    + Adicionar diarista
                </a>
            </div>
        </div>

        {{-- Primeira linha de cards: Métricas principais --}}
        <div class="dashboard-cards-row flex flex-col md:flex-row gap-5">
            {{-- Card 1: Total de diaristas --}}
            <div class="dashboard-card-item bg-pink-600 text-white rounded-2xl px-6 py-7 shadow-md flex flex-col items-center justify-center text-center min-h-[160px]">
                <span class="text-lg font-medium text-pink-100">
                    Total de diaristas
                </span>

                <p class="text-3xl font-bold tracking-tight my-3">
                    {{ $totalDiaristas }}
                </p>

                <span class="w-16 h-16 rounded-full bg-white/15 flex items-center justify-center">
                    <svg class="w-12 h-12 text-white" width="60" height="60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="9" cy="14" r="5" />
                        <circle cx="17" cy="7" r="3" />
                        <circle cx="17.5" cy="16.5" r="2" />
                    </svg>
                </span>
            </div>

            {{-- Card 2: Serviço mais requisitado --}}
            <div class="dashboard-card-item bg-white text-gray-800 rounded-2xl px-6 py-7 shadow-sm flex flex-col items-center justify-center text-center min-h-[160px]">
                <span class="text-lg font-medium text-gray-600">
                    Serviço mais requisitado
                </span>

                <p class="text-xl font-bold text-gray-800 tracking-tight my-3">
                    {{ $servicoMaisRequisitado }}
                </p>

                <span class="w-16 h-16 rounded-full bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg class="w-12 h-12" width="50" height="50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.25c0 0-6.5 6.85-6.5 11.45a6.5 6.5 0 0013 0c0-4.6-6.5-11.45-6.5-11.45z" />
                    </svg>
                </span>
            </div>

            {{-- Card 3: Média salarial --}}
            <div class="dashboard-card-item bg-white text-gray-800 rounded-2xl px-6 py-7 shadow-sm flex flex-col items-center justify-center text-center min-h-[160px]">
                <span class="text-lg font-medium text-gray-600">
                    Média salarial
                </span>

                <p class="text-3xl font-bold text-gray-800 tracking-tight my-3">
                    R$ {{ number_format((float) $mediaSalarial, 2, ',', '.') }}
                </p>

                <span class="w-16 h-16 rounded-full bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg class="w-12 h-12" width="60" height="60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="6" width="20" height="12" rx="2" />
                        <circle cx="12" cy="12" r="2.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12h.01M18 12h.01" />
                    </svg>
                </span>
            </div>
        </div>

        {{-- Segunda linha de cards: Estado com mais funcionárias + Média de visitas (fictícias) --}}
        <div class="dashboard-cards-row flex flex-col md:flex-row gap-5">
            {{-- Card 4: Estado com mais funcionárias --}}
            <div class="dashboard-card-item bg-white text-gray-800 rounded-2xl px-6 py-7 shadow-sm flex flex-col items-center justify-center text-center min-h-[160px]">
                <span class="text-lg font-medium text-gray-600">
                    Estado com mais funcionárias
                </span>

                <p class="text-3xl font-bold text-pink-600 tracking-tight my-3">
                    {{ $estadoMaisFuncionarias ?? 'PR' }}
                </p>

                <span class="w-16 h-16 rounded-full bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg class="w-12 h-12" width="55" height="55" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>

            {{-- Card 5 (Fake): Média diária de visitas ao app --}}
            <div class="dashboard-card-item bg-white text-gray-800 rounded-2xl px-6 py-7 shadow-sm flex flex-col items-center justify-center text-center min-h-[160px]">
                <span class="text-lg font-medium text-gray-600">
                    Média de visitas ao app (dia)
                </span>

                <p class="text-3xl font-bold text-gray-800 tracking-tight my-3">
                    1.420
                </p>

                <span class="w-16 h-16 rounded-full bg-pink-50 text-pink-500 flex items-center justify-center">
                    <svg class="w-12 h-12" width="55" height="55" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </span>
            </div>

            {{-- Card 6 (Fake): Média semanal de visitas ao app --}}
            <div class="dashboard-card-item bg-pink-600 text-white rounded-2xl px-6 py-7 shadow-md flex flex-col items-center justify-center text-center min-h-[160px]">
                <span class="text-lg font-medium text-pink-100">
                    Média de visitas ao app (semana)
                </span>

                <p class="text-3xl font-bold tracking-tight my-3">
                    9.850
                </p>

                <span class="w-16 h-16 rounded-full bg-white/15 flex items-center justify-center">
                    <svg class="w-12 h-12 text-white" width="55" height="55" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </span>
            </div>
        </div>


       {{-- Subtítulo indicando o local de chamados (maior e bem afastado dos cards) --}}
        <div class="mt-12 mb-4" style="margin-top: 48px; margin-bottom: 16px;">
            <h2 class="text-xl font-bold text-gray-800">
                Central de Atendimento • Fila de Chamados
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Acompanhe as ocorrências e solicitações enviadas pelos clientes
            </p>
        </div>

        {{-- Seção Fake de Reclamações / Avaliações Recentes --}}
        <div class="bg-white rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Reclamações Recentes</h3>
                    <p class="text-xs text-gray-500">Últimos chamados abertos por clientes na plataforma</p>
                </div>
                <span class="bg-pink-100 text-pink-700 text-xs font-semibold px-3 py-1 rounded-full">
                    3 pendentes
                </span>
            </div>

            {{-- Lista com mais respiro entre cada reclamação --}}
            <div class="space-y-6" style="display: flex; flex-direction: column; gap: 20px;">
                {{-- Reclamação 1 --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 rounded-xl bg-pink-50/60">
                    <div class="flex items-start sm:items-center gap-4">
                        <img
                            src="https://randomuser.me/api/portraits/women/44.jpg"
                            alt="Foto de Mariana Costa"
                            class="w-12 h-12 rounded-full object-cover shrink-0 shadow-sm"
                            style="width: 48px; height: 48px;"
                        >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="text-sm font-bold text-gray-800">Mariana Costa</h4>
                                <span class="text-xs text-gray-400">• Há 2 horas</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">
                                A profissional atrasou 40 minutos para iniciar a limpeza pesada agendada pela manhã.
                            </p>
                        </div>
                    </div>

                    <span class="self-start sm:self-center shrink-0 text-xs font-medium bg-amber-100 text-amber-800 px-3 py-1 rounded-full">
                        Em análise
                    </span>
                </div>

                {{-- Reclamação 2 --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 rounded-xl bg-pink-50/60">
                    <div class="flex items-start sm:items-center gap-4">
                        <img
                            src="https://randomuser.me/api/portraits/men/32.jpg"
                            alt="Foto de Carlos Eduardo"
                            class="w-12 h-12 rounded-full object-cover shrink-0 shadow-sm"
                            style="width: 48px; height: 48px;"
                        >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="text-sm font-bold text-gray-800">Carlos Eduardo</h4>
                                <span class="text-xs text-gray-400">• Ontem</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">
                                Faltou finalizar a limpeza dos vidros da varanda conforme combinado no pacote.
                            </p>
                        </div>
                    </div>

                    <span class="self-start sm:self-center shrink-0 text-xs font-medium bg-red-100 text-red-700 px-3 py-1 rounded-full">
                        Urgente
                    </span>
                </div>

                {{-- Reclamação 3 --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5 rounded-xl bg-pink-50/60">
                    <div class="flex items-start sm:items-center gap-4">
                        <img
                            src="https://randomuser.me/api/portraits/women/68.jpg"
                            alt="Foto de Fernanda Lima"
                            class="w-12 h-12 rounded-full object-cover shrink-0 shadow-sm"
                            style="width: 48px; height: 48px;"
                        >
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="text-sm font-bold text-gray-800">Fernanda Lima</h4>
                                <span class="text-xs text-gray-400">• 3 dias atrás</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">
                                Dúvida sobre o reembolso de uma diária cancelada com antecedência pelo aplicativo.
                            </p>
                        </div>
                    </div>

                    <span class="self-start sm:self-center shrink-0 text-xs font-medium bg-green-100 text-green-700 px-3 py-1 rounded-full">
                        Resolvido
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection