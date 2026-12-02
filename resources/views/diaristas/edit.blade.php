
@extends('layouts.app')

@section('title', 'Editar diarista')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-8">

    <h1 class="text-2xl font-bold mb-2">
        Editar diarista
    </h1>

    <p class="text-gray-500 mb-8">
        Atualize as informações da profissional.
    </p>

    <form action="{{ route('diaristas.update', $diarista) }}" method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('diaristas.form')

        <div class="flex gap-3 mt-8">

            <button type="submit"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-lg font-semibold">
                Salvar alterações
            </button>

            <a href="{{ route('diaristas.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection
