
@extends('layouts.app')

@section('title', 'Cadastrar diarista')

@section('content')

<div class="bg-white rounded-xl shadow-sm p-8">

    <h1 class="text-2xl font-bold mb-2">
        Cadastrar diarista
    </h1>

    <p class="text-gray-500 mb-8">
        Preencha os dados da profissional.
    </p>

    <form action="{{ route('diaristas.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        @include('diaristas.form')

        <div class="flex gap-3 mt-8">

            <button type="submit"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-lg font-semibold">
                Cadastrar
            </button>

            <a href="{{ route('diaristas.index') }}"
               class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">
                Cancelar
            </a>

        </div>

    </form>

</div>

@endsection
