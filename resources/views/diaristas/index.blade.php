@extends('layouts.app')

@section('title', 'Diaristas cadastradas')

@section('content')

<div class="space-y-6" style="display: flex; flex-direction: column; gap: 24px;">

    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4" style="gap: 16px;">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 tracking-tight">
                Diaristas cadastradas
            </h1>
            <p class="text-sm text-gray-500 mt-1.5" style="margin-top: 6px;">
                Gerencie os profissionais cadastrados na plataforma.
            </p>
        </div>

        <a href="{{ route('diaristas.create') }}"
           class="inline-flex items-center gap-2 bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-xl text-sm font-semibold shadow-sm transition shrink-0"
           style="border-radius: 12px;">
            <span>+ Nova diarista</span>
        </a>
    </div>

    {{-- Feedback de sucesso --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-5 py-4 rounded-2xl text-sm font-medium shadow-2xs"
             style="padding: 16px 20px; border-radius: 16px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Filtro por serviço --}}
    <form method="GET"
          action="{{ route('diaristas.index') }}"
          class="bg-white rounded-3xl shadow-sm p-5 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4"
          style="padding: 20px 24px; border-radius: 24px; gap: 16px;">

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1" style="gap: 12px;">
            <label for="servico_id" class="text-sm font-semibold text-gray-700 shrink-0">
                Filtrar por serviço:
            </label>

            <select id="servico_id"
                    name="servico_id"
                    class="w-full sm:w-72 rounded-xl border border-pink-100 bg-pink-50/40 px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-pink-400"
                    style="padding: 10px 16px; border-radius: 12px;">
                <option value="">Todos os serviços</option>
                @foreach ($servicos as $servico)
                    <option value="{{ $servico->id }}" @selected($servicoSelecionado == $servico->id)>
                        {{ $servico->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-3 shrink-0" style="gap: 12px;">
            <button type="submit"
                    class="inline-flex items-center justify-center bg-pink-600 hover:bg-pink-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition cursor-pointer"
                    style="padding: 10px 20px; border-radius: 12px;">
                Filtrar
            </button>

            @if ($servicoSelecionado)
                <a href="{{ route('diaristas.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-medium bg-pink-50 hover:bg-pink-100 text-pink-700 transition"
                   style="padding: 10px 16px; border-radius: 12px;">
                    Limpar
                </a>
            @endif
        </div>
    </form>

    {{-- Card da listagem sem contorno --}}
    <div class="bg-white rounded-3xl shadow-sm overflow-hidden"
         style="border-radius: 24px; border: none;">

        @if ($diaristas->isEmpty())

            <div class="p-10 text-center" style="padding: 48px 24px;">
                @if ($servicoSelecionado)
                    <h2 class="text-xl font-bold text-gray-800 mb-2">
                        Nenhuma diarista encontrada para esse serviço
                    </h2>

                    <p class="text-sm text-gray-500 mb-6" style="margin-bottom: 24px;">
                        Tente selecionar outro serviço ou limpar o filtro para ver todas.
                    </p>

                    <a href="{{ route('diaristas.index') }}"
                       class="inline-flex items-center justify-center bg-pink-600 hover:bg-pink-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition"
                       style="border-radius: 12px;">
                        Limpar filtro
                    </a>
                @else
                    <h2 class="text-xl font-bold text-gray-800 mb-2">
                        Nenhuma diarista cadastrada
                    </h2>

                    <p class="text-sm text-gray-500 mb-6" style="margin-bottom: 24px;">
                        Comece cadastrando sua primeira profissional.
                    </p>

                    <a href="{{ route('diaristas.create') }}"
                       class="inline-flex items-center justify-center bg-pink-600 hover:bg-pink-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition"
                       style="border-radius: 12px;">
                        Cadastrar diarista
                    </a>
                @endif
            </div>

        @else

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse" style="border: none;">

                    <thead class="bg-pink-100/80 text-pink-800 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="py-4 px-5 text-left font-bold" style="padding: 16px 20px;">Nome</th>
                            <th class="py-4 px-5 text-center font-bold" style="padding: 16px 20px;">Telefone</th>
                            <th class="py-4 px-5 text-center font-bold" style="padding: 16px 20px;">Estado</th>
                            <th class="py-4 px-5 text-center font-bold" style="padding: 16px 20px;">Cidade</th>
                            <th class="py-4 px-5 text-center font-bold" style="padding: 16px 20px;">Disponibilidade</th>
                            <th class="py-4 px-5 text-center font-bold" style="padding: 16px 20px;"> </th>
                        </tr>
                    </thead>

                    <tbody class="text-sm text-gray-700">

                        @foreach ($diaristas as $diarista)
                            @php
                                $iniciais = collect(explode(' ', trim($diarista->nome)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))
                                    ->implode('');
                            @endphp

                            <tr class="hover:bg-pink-50/60 transition" style="border: none;">

                                {{-- Nome + mini avatar --}}
                                <td class="py-4 px-5 font-semibold text-gray-800 whitespace-nowrap" style="padding: 16px 20px; border: none;">
                                    <div class="flex items-center gap-3" style="gap: 12px;">
                                        @if ($diarista->foto)
                                            <img
                                                src="{{ asset('storage/' . $diarista->foto) }}"
                                                alt="Foto de {{ $diarista->nome }}"
                                                class="w-9 h-9 rounded-full object-cover shrink-0"
                                                style="width: 36px; height: 36px;"
                                            >
                                        @else
                                            <span
                                                class="w-9 h-9 rounded-full bg-pink-100 text-pink-700 font-bold text-xs flex items-center justify-center shrink-0"
                                                style="width: 36px; height: 36px;"
                                            >
                                                {{ $iniciais ?: 'D' }}
                                            </span>
                                        @endif

                                        <span>{{ $diarista->nome }}</span>
                                    </div>
                                </td>

                                <td class="py-4 px-5 text-center whitespace-nowrap" style="padding: 16px 20px; border: none;">
                                    {{ $diarista->telefone ?: '—' }}
                                </td>

                                <td class="py-4 px-5 text-center whitespace-nowrap" style="padding: 16px 20px; border: none;">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-pink-50 text-pink-700">
                                        {{ $diarista->estado }}
                                    </span>
                                </td>

                                <td class="py-4 px-5 text-center whitespace-nowrap" style="padding: 16px 20px; border: none;">
                                    {{ $diarista->cidade }}
                                </td>

                                <td class="py-4 px-5 text-center whitespace-nowrap" style="padding: 16px 20px; border: none;">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-pink-100/70 text-gray-700">
                                        {{ $diarista->disponibilidade ?: 'A combinar' }}
                                    </span>
                                </td>

                                {{-- Ações --}}
                                <td class="py-4 px-5 text-center whitespace-nowrap" style="padding: 16px 20px; border: none;">
                                    <div class="inline-flex items-center justify-center gap-2" style="gap: 8px;">
                                        <a href="{{ route('diaristas.show', $diarista) }}"
                                           class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-pink-50 hover:bg-pink-100 text-pink-700 transition">
                                            Ver perfil
                                        </a>

                                        <a href="{{ route('diaristas.edit', $diarista) }}"
                                           class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 hover:bg-blue-100 text-blue-700 transition">
                                            Editar
                                        </a>

                                        <form action="{{ route('diaristas.destroy', $diarista) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Deseja realmente excluir esta diarista?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 hover:bg-red-100 text-red-700 transition cursor-pointer">
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- Paginação --}}
            <div class="px-6 py-4 bg-pink-50/30" style="padding: 16px 24px; border: none;">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-3" style="gap: 12px;">
                    <p class="text-sm text-gray-500">
                        Exibindo {{ $diaristas->firstItem() ?? 0 }}
                        até {{ $diaristas->lastItem() ?? 0 }}
                        de {{ $diaristas->total() }} diaristas.
                    </p>

                    <div>
                        {{ $diaristas->links() }}
                    </div>
                </div>
            </div>

        @endif

    </div>

</div>

@endsection