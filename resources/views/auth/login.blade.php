@extends('layouts.app')

@section('title', 'Entrar')

@section('content')
<div class="w-full bg-white rounded-3xl shadow-sm"
     style="max-width: 440px; width: 100%; margin: 0 auto; padding: 32px; border-radius: 24px; box-sizing: border-box;">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Entrar</h1>
    <p class="text-sm text-gray-500" style="margin-bottom: 24px;">
        Faça login para criar, editar ou excluir diaristas.
    </p>

    <form method="POST" action="{{ route('login.attempt') }}" style="display: flex; flex-direction: column; gap: 16px;">
        @csrf

        <div>
            <label for="email"
                   class="block text-sm font-semibold text-gray-700"
                   style="display: block; margin-bottom: 6px;">
                E-mail
            </label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   class="w-full rounded-xl border border-pink-200 bg-pink-50/40 text-sm text-gray-700"
                   style="width: 100%; padding: 12px 14px; border-radius: 12px; box-sizing: border-box;">
            @error('email')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password"
                   class="block text-sm font-semibold text-gray-700"
                   style="display: block; margin-bottom: 6px;">
                Senha
            </label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   class="w-full rounded-xl border border-pink-200 bg-pink-50/40 text-sm text-gray-700"
                   style="width: 100%; padding: 12px 14px; border-radius: 12px; box-sizing: border-box;">
            @error('password')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center" style="display: flex; align-items: center; gap: 8px;">
            <input id="remember"
                   type="checkbox"
                   name="remember"
                   class="rounded border-pink-200 text-pink-600"
                   style="width: 16px; height: 16px;">
            <label for="remember" class="text-sm text-gray-600">Lembrar de mim</label>
        </div>

        <button type="submit"
                class="w-full bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer"
                style="width: 100%; padding: 12px 16px; border-radius: 12px; box-sizing: border-box;">
            Entrar
        </button>
    </form>
</div>
@endsection