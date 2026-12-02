
@extends('layouts.app')

@section('title', 'Diaristas cadastradas')

@section('content')

<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

    <div>
        <h1 class="text-3xl font-bold text-gray-800 ">
            Diaristas cadastradas
        </h1>

        <p class="text-gray-500 mt-2">
            Gerencie os profissionais cadastrados na plataforma.
        </p>
    </div>

    <a href="{{ route('diaristas.create') }}"
       class="bg-pink-600 hover:bg-pink-700 text-white px-5 py-3 rounded-lg font-semibold">
        + Nova diarista
    </a>

</div>

@if (session('success'))
    <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden">

    @if ($diaristas->isEmpty())

        <div class="p-10 text-center">
            <h2 class="text-xl font-semibold mb-2">
                Nenhuma diarista cadastrada
            </h2>

            <p class="text-gray-500 mb-5">
                Comece cadastrando sua primeira profissional.
            </p>

            <a href="{{ route('diaristas.create') }}"
               class="text-pink-600 font-semibold hover:underline">
                Cadastrar diarista
            </a>
        </div>

    @else

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-pink-100 text-pink-800 text-center">
                    <tr>
                        <th class="p-4">Nome</th>
                        <th class="p-4">Telefone</th>
                        <th class="p-4">Estado</th>
                        <th class="p-4">Cidade</th>
                        <th class="p-4">Disponibilidade</th>
                        <th class="p-4"></th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($diaristas as $diarista)
                        <tr class="border-t hover:bg-pink-50">

                            <td class="p-4 font-medium text-center">
                                {{ $diarista->nome }}
                            </td>

                            <td class="p-4 text-center">
                                {{ $diarista->telefone }}
                            </td>

                             <td class="p-4 text-center">
                                {{ $diarista->estado }}
                            </td>

                            <td class="p-4 text-center">
                                {{ $diarista->cidade }}
                            </td>

                            <td class="p-4 text-center">
                                {{ $diarista->disponibilidade }}
                            </td>

                            <td class="p-4 text-center">
                                <div class="flex gap-3">

                                    <a href="{{ route('diaristas.show', $diarista) }}"
   class="text-pink-600 hover:underline">
    Visualizar Informações Da Diarista
</a>

                                    <a href="{{ route('diaristas.edit', $diarista) }}"
                                       class="text-blue-600 hover:underline">
                                        Editar
                                    </a>

                                    <form action="{{ route('diaristas.destroy', $diarista) }}"
                                          method="POST"
                                          onsubmit="return confirm('Deseja realmente excluir esta diarista?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:underline">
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
        <div class="px-6 py-4 border-t border-gray-100">

            <div class="flex flex-col sm:flex-row justify-between items-center gap-3">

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

@endsection
