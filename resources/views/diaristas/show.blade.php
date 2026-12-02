```php
@extends('layouts.app')

@section('title', 'Detalhes da diarista')

@section('content')

<div class="mb-8">

    <a href="{{ route('diaristas.index') }}"
       class="text-pink-600 hover:underline">
        ← Voltar para listagem
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm p-8">

    <div class="flex justify-between items-start mb-8">
        <div class="flex items-center gap-4">

            @if ($diarista->foto)
                <img
                    src="{{ asset('storage/' . $diarista->foto) }}"
                    alt="Foto de {{ $diarista->nome }}"
                    class="w-20 h-20 rounded-full object-cover"
                >
            @endif

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    {{ $diarista->nome }}
                </h1>

                <p class="text-gray-500 mt-2">
                    Informações da profissional cadastrada
                </p>
            </div>
        </div>

        <a href="{{ route('diaristas.edit', $diarista) }}"
           class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg font-semibold">
            Editar informações
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-10">

        <div class="mb-6">
            <p class="text-sm text-gray-500">Nome completo</p>
            <p class="font-semibold">{{ $diarista->nome }}</p>
        </div>

        <div class="mb-6">
            <p class="text-sm text-gray-500">E-mail</p>
            <p class="font-semibold">{{ $diarista->email }}</p>
        </div>

        <div class="mb-6">
            <p class="text-sm text-gray-500">Telefone</p>
            <p class="font-semibold">{{ $diarista->telefone }}</p>
        </div>

        <div class="mb-6">
            <p class="text-sm text-gray-500">Disponibilidade</p>
            <p class="font-semibold">{{ $diarista->disponibilidade }}</p>
        </div>

        <div class="mb-6">
            <p class="text-sm text-gray-500">Estado</p>
            <p class="font-medium">{{ $diarista->estado }}</p>
        </div>

        <div class="mb-6">
            <p class="text-sm text-gray-500">Cidade</p>
            <p class="font-semibold">{{ $diarista->cidade }}</p>
        </div>

        {{-- Valor da diária --}}
        <div class="mb-6">
            <p class="text-sm text-gray-500">Valor da diária</p>
            <p class="font-semibold">
                R$ {{ number_format((float) $diarista->valor_diaria, 2, ',', '.') }}
            </p>
        </div>

        {{-- Serviços oferecidos --}}
        <div class="mb-6">
            <p class="text-sm text-gray-500 mb-2">Serviços oferecidos</p>

            @if ($diarista->servicos && count($diarista->servicos) > 0)
                <ul class="list-disc list-inside font-semibold">
                    @foreach ($diarista->servicos as $servico)
                        <li>{{ $servico }}</li>
                    @endforeach
                </ul>
            @else
                <p class="font-semibold">Nenhum serviço informado.</p>
            @endif
        </div>

        <div class="md:col-span-2">
            <p class="text-sm text-gray-500">Descrição</p>
            <p class="font-semibold">
                {{ $diarista->descricao ?: 'Nenhuma descrição informada.' }}
            </p>
        </div>

    </div>

</div>

@endsection
```