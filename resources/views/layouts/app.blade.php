<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Conecta Diaristas</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-pink-50 min-h-screen flex flex-col text-gray-800">

    <header class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-3 flex items-center justify-between">

            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo Conecta Diarista"
                        style="width: 70px; height: 70px; max-width: 70px; object-fit: contain;"
                    >
                </a>

                <div>
                    <a href="{{ route('dashboard') }}"
                       class="text-2xl font-bold text-pink-600">
                        Conecta Diaristas
                    </a>

                    <p class="text-sm text-gray-500">
                        Cadastro e gerenciamento de profissionais
                    </p>
                </div>
            </div>

           <div class="ml-auto flex items-center gap-3">
                @auth
                    <span class="text-sm text-gray-600">
                        {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button
                            type="submit"
                            class="bg-pink-100 hover:bg-pink-200 text-pink-700
                                   px-4 py-2 rounded-lg text-sm font-medium transition cursor-pointer"
                        >
                            Sair
                        </button>
                    </form>
        
                @endauth
            </div>

        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10 w-full flex-1">
        @yield('content')
    </main>

    <footer class="bg-white text-center py-6 border-t border-pink-100">

        <p class="text-base font-semibold text-pink-600 mb-2">
            Conecta Diaristas
        </p>

        <p class="text-sm text-gray-600 mb-3">
            Uma plataforma para aproximar profissionais e clientes.
        </p>

        <p class="text-xs text-gray-400">
            Projeto acadêmico · &copy; {{ date('Y') }} Conecta Diaristas
        </p>

    </footer>

</body>
</html>