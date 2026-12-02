@extends('layouts.app')

@section('title', 'Detalhes da diarista')

@section('content')

@php
    $iniciais = collect(explode(' ', trim($diarista->nome)))
        ->filter()
        ->take(2)
        ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
        ->implode('');

    $notaFake = '4,' . (6 + ($diarista->id % 4));
    $totalAvaliacoesFake = 18 + (($diarista->id * 9) % 42);

    $descricaoLimpa = trim((string) $diarista->descricao);
    if ($descricaoLimpa === 'Ex et pariatur ut inventore et doloremque esse.') {
        $descricaoLimpa = '';
    }
@endphp

<div class="max-w-4xl mx-auto px-2 sm:px-4 space-y-8" style="display: flex; flex-direction: column; gap: 28px;">

    <div class="mb-2" style="margin-bottom: 8px;">
        <a href="{{ route('diaristas.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-pink-600 hover:text-pink-700 transition">
            <span>←</span>
            <span>Voltar para listagem</span>
        </a>
    </div>

    {{-- Card principal bem arredondado no estilo do dashboard --}}
    <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-sm space-y-8" style="padding: 36px; border-radius: 24px; display: flex; flex-direction: column; gap: 32px;">

        {{-- Topo: foto, nome, estrelinhas e botão --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6" style="gap: 24px;">
            <div class="flex items-center gap-5" style="gap: 20px;">
                @if ($diarista->foto)
                    <img
                        src="{{ asset('storage/' . $diarista->foto) }}"
                        alt="Foto de {{ $diarista->nome }}"
                        class="w-20 h-20 rounded-full object-cover shadow-sm shrink-0"
                        style="width: 80px; height: 80px;"
                    >
                @else
                    <div
                        class="w-20 h-20 rounded-full bg-pink-600 text-white font-bold text-2xl flex items-center justify-center shadow-sm shrink-0"
                        style="width: 80px; height: 80px;"
                    >
                        {{ $iniciais ?: 'D' }}
                    </div>
                @endif

                <div class="space-y-2" style="display: flex; flex-direction: column; gap: 8px;">
                    <h1 class="text-2xl font-bold text-gray-800 tracking-tight">
                        {{ $diarista->nome }}
                    </h1>

                    {{-- Estrelinhas de satisfação --}}
                    <div class="flex items-center gap-2" style="gap: 8px; color: #fbbf24;">
                        <div class="flex items-center gap-1" style="gap: 4px;">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 fill-current" width="16" height="16" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                </svg>
                            @endfor
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $notaFake }}</span>
                        <span class="text-xs text-gray-400">({{ $totalAvaliacoesFake }} avaliações)</span>
                    </div>

                    <p class="text-sm text-gray-500">
                        {{ $diarista->cidade }} • {{ $diarista->estado }}
                    </p>
                </div>
            </div>

            <a href="{{ route('diaristas.edit', $diarista) }}"
               class="self-start sm:self-center inline-flex items-center gap-2 bg-pink-600 hover:bg-pink-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium shadow-sm transition shrink-0"
               style="border-radius: 12px;">
                Editar diarista
            </a>
        </div>

        {{-- Mini-cards de destaque bem arredondados --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 my-2" style="gap: 24px; margin-top: 8px; margin-bottom: 8px;">
            <div class="bg-pink-600 text-white rounded-3xl px-6 py-6 shadow-md flex flex-col items-center justify-center text-center" style="padding: 24px; border-radius: 24px;">
                <span class="text-sm font-medium text-pink-100">
                    Valor da diária
                </span>
                <p class="text-2xl font-bold tracking-tight mt-2" style="margin-top: 8px;">
                    R$ {{ number_format((float) $diarista->valor_diaria, 2, ',', '.') }}
                </p>
            </div>

            <div class="bg-pink-50/70 text-gray-800 rounded-3xl px-6 py-6 flex flex-col items-center justify-center text-center" style="padding: 24px; border-radius: 24px;">
                <span class="text-base uppercase font-medium text-gray-500">
                    Disponibilidade
                </span>
                <p class="text-base font-bold  text-gray-800 mt-2" style="margin-top: 8px;">
                    {{ $diarista->disponibilidade ?: 'A combinar' }}
                </p>
            </div>
        </div>

        {{-- Telefone e E-mail na mesma linha --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2" style="gap: 24px; padding-top: 8px;">
            <div class="space-y-2" style="display: flex; flex-direction: column; gap: 8px;">
                <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Telefone
                </span>
                <p class="text-sm font-medium text-gray-700 break-all">
                    {{ $diarista->telefone ?: 'Não informado' }}
                </p>
            </div>

            <div class="space-y-2" style="display: flex; flex-direction: column; gap: 8px;">
                <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                    E-mail
                </span>
                <p class="text-sm font-medium text-gray-700 break-all">
                    {{ $diarista->email ?: 'Não informado' }}
                </p>
            </div>
        </div>

        {{-- Serviços oferecidos bem centralizados pq esse negocio queria ficar de ladinho --}}
        <div class="pt-4 flex flex-col items-center text-center space-y-3" style="padding-top: 16px; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 12px;">
            <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                Serviços oferecidos
            </span>

            @if ($diarista->servicos->isNotEmpty())
                <div class="flex flex-wrap items-center justify-center gap-2.5" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 10px;">
                    @foreach ($diarista->servicos as $servico)
                        <span class="px-4 py-1.5 rounded-full text-xs font-semibold bg-pink-100 text-pink-700">
                            {{ $servico->nome }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400">Nenhum serviço informado.</p>
            @endif
        </div>

        {{-- Descrição --}}
        <div class="pt-6 border-t border-gray-100 space-y-2" style="padding-top: 24px; display: flex; flex-direction: column; gap: 8px;">
            <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">
                Descrição
            </span>
            <p class="text-sm text-gray-600 leading-relaxed">
                {{ $descricaoLimpa !== '' ? $descricaoLimpa : 'Nenhuma descrição informada.' }}
            </p>
        </div>

    </div>

</div>

@endsection