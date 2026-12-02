
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Conecta Diaristas</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-pink-50 min-h-screen text-gray-800">

    <header class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-5">
            <a href="{{ route('diaristas.index') }}"
               class="text-2xl font-bold text-pink-600">
                Conecta Diaristas
            </a>

            <p class="text-sm text-gray-500">
                Cadastro e gerenciamento de profissionais
            </p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    <footer class="text-center text-sm text-gray-500 py-6">
        Conecta Diaristas - Projeto acadêmico
    </footer>

</body>
</html>
