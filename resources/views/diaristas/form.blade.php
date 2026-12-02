
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    {{-- Foto da diarista --}}
    <div class="md:col-span-2">
        <label class="block font-medium mb-2">Foto da diarista</label>

        <input
            type="file"
            name="foto"
            accept="image/jpeg,image/png,image/webp"
            class="w-full border rounded-lg p-3"
        >

        @error('foto')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror

        @if (isset($diarista) && $diarista->foto)
            <div class="mt-4">
                <p class="text-sm text-gray-500 mb-2">Foto atual:</p>
                <img
                    src="{{ asset('storage/' . $diarista->foto) }}"
                    alt="Foto de {{ $diarista->nome }}"
                    class="w-28 h-28 rounded-full object-cover"
                >
            </div>
        @endif
    </div>

    {{-- Nome --}}
    <div>
        <label class="block font-medium mb-2">Nome completo</label>

        <input
            type="text"
            name="nome"
            id="nome"
            value="{{ old('nome', $diarista->nome ?? '') }}"
            oninput="mascaraNome(this)"
            class="w-full border rounded-lg p-3"
            placeholder="Digite o nome completo"
            required
        >

        @error('nome')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- E-mail --}}
    <div>
        <label class="block font-medium mb-2">E-mail</label>

        <input
            type="email"
            name="email"
            value="{{ old('email', $diarista->email ?? '') }}"
            class="w-full border rounded-lg p-3"
            required
        >

        @error('email')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Telefone --}}
    <div>
        <label class="block font-medium mb-2">Telefone</label>

        <input
            type="text"
            name="telefone"
            id="telefone"
            value="{{ old('telefone', $diarista->telefone ?? '') }}"
            maxlength="15"
            placeholder="(42) 99999-9999"
            class="w-full border rounded-lg p-3"
            oninput="mascaraTelefone(this)"
            required
        >

        @error('telefone')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Estado --}}
    <div>
        <label for="estado" class="block font-medium mb-2">
            Estado
        </label>

        <select
            name="estado"
            id="estado"
            class="w-full border rounded-lg p-3"
            required
        >
            <option value="">Carregando estados...</option>
        </select>

        @error('estado')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Cidade --}}
    <div>
        <label for="cidade" class="block font-medium mb-2">
            Cidade
        </label>

        <select
            name="cidade"
            id="cidade"
            class="w-full border rounded-lg p-3"
            required
            disabled
        >
            <option value="">Selecione primeiro um estado</option>
        </select>

        @error('cidade')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Disponibilidade --}}
    <div>
        <label class="block font-medium mb-2">Disponibilidade</label>

        <select
            name="disponibilidade"
            class="w-full border rounded-lg p-3"
            required
        >
            <option value="">Selecione</option>

            <option value="Manhã"
                {{ old('disponibilidade', $diarista->disponibilidade ?? '') == 'Manhã' ? 'selected' : '' }}>
                Manhã
            </option>

            <option value="Tarde"
                {{ old('disponibilidade', $diarista->disponibilidade ?? '') == 'Tarde' ? 'selected' : '' }}>
                Tarde
            </option>

            <option value="Integral"
                {{ old('disponibilidade', $diarista->disponibilidade ?? '') == 'Integral' ? 'selected' : '' }}>
                Integral
            </option>
        </select>

        @error('disponibilidade')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Valor da diária --}}
<div>
    <label for="valor_diaria" class="block font-medium mb-2">
        Valor da diária (R$)
    </label>

    <input
        type="number"
        name="valor_diaria"
        id="valor_diaria"
        value="{{ old('valor_diaria', $diarista->valor_diaria ?? '') }}"
        min="0"
        max="500"
        step="0.01"
        placeholder="Ex.: 150.00"
        class="w-full border rounded-lg p-3"
        required
    >

    @error('valor_diaria')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

{{-- Serviços oferecidos --}}
<div class="md:col-span-2">

    <label class="block font-medium mb-3">
        Serviços oferecidos
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

        @php
            $servicosSelecionados = old(
                'servicos',
                $diarista->servicos ?? []
            );
        @endphp

        <label class="flex items-center gap-2">
            <input
                type="checkbox"
                name="servicos[]"
                value="Limpeza da casa"
                class="accent-pink-600"
                {{ in_array('Limpeza da casa', $servicosSelecionados) ? 'checked' : '' }}
            >
            Limpar a casa
        </label>

        <label class="flex items-center gap-2">
            <input
                type="checkbox"
                name="servicos[]"
                value="Passar roupas"
                class="accent-pink-600"
                {{ in_array('Passar roupas', $servicosSelecionados) ? 'checked' : '' }}
            >
            Passar roupas
        </label>

        <label class="flex items-center gap-2">
            <input
                type="checkbox"
                name="servicos[]"
                value="Cozinhar"
                class="accent-pink-600"
                {{ in_array('Cozinhar', $servicosSelecionados) ? 'checked' : '' }}
            >
            Cozinhar
        </label>

        <label class="flex items-center gap-2">
            <input
                type="checkbox"
                name="servicos[]"
                value="Lavanderia"
                class="accent-pink-600"
                {{ in_array('Lavanderia', $servicosSelecionados) ? 'checked' : '' }}
            >
            Lavanderia
        </label>

    </div>

    @error('servicos')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

    @error('servicos.*')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror

</div>

    {{-- Descrição --}}
    <div class="md:col-span-2">
        <label class="block font-medium mb-2">Descrição (opcional)</label>

        <textarea
            name="descricao"
            rows="4"
            class="w-full border rounded-lg p-3"
        >{{ old('descricao', $diarista->descricao ?? '') }}</textarea>

        @error('descricao')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>

<script>
    // Máscara para o nome
    function mascaraNome(campo) {
        campo.value = campo.value.replace(/[^\p{L}\s]/gu, '');
    }

    // Máscara para telefone
    function mascaraTelefone(campo) {
        let numeros = campo.value.replace(/\D/g, '');

        numeros = numeros.slice(0, 11);

        if (numeros.length <= 2) {
            campo.value = numeros.length > 0 ? '(' + numeros : '';
            return;
        }

        let ddd = numeros.slice(0, 2);
        let telefone = numeros.slice(2);

        if (numeros.length <= 10) {
            if (telefone.length <= 4) {
                campo.value = `(${ddd}) ${telefone}`;
            } else {
                campo.value = `(${ddd}) ${telefone.slice(0, 4)}-${telefone.slice(4)}`;
            }
        } else {
            if (telefone.length <= 5) {
                campo.value = `(${ddd}) ${telefone}`;
            } else {
                campo.value = `(${ddd}) ${telefone.slice(0, 5)}-${telefone.slice(5)}`;
            }
        }
    }

    // Integração com a API do IBGE
    document.addEventListener('DOMContentLoaded', function () {

        const estadoSelect = document.getElementById('estado');
        const cidadeSelect = document.getElementById('cidade');

        // Recupera valores anteriores ou dados da diarista
        const estadoAtual = @json(old('estado', $diarista->estado ?? ''));
        const cidadeAtual = @json(old('cidade', $diarista->cidade ?? ''));

        // Busca os estados brasileiros
        async function carregarEstados() {
            try {
                const resposta = await fetch(
                    'https://servicodados.ibge.gov.br/api/v1/localidades/estados?orderBy=nome'
                );

                if (!resposta.ok) {
                    throw new Error('Não foi possível carregar os estados.');
                }

                const estados = await resposta.json();

                estadoSelect.innerHTML = '<option value="">Selecione um estado</option>';

                estados.forEach(function (estado) {
                    const opcao = document.createElement('option');

                    opcao.value = estado.sigla;
                    opcao.textContent = estado.nome;

                    estadoSelect.appendChild(opcao);
                });

                // Recupera o estado selecionado anteriormente
                if (estadoAtual) {
                    estadoSelect.value = estadoAtual;
                    await carregarCidades(estadoAtual);
                }

            } catch (erro) {
                estadoSelect.innerHTML = '<option value="">Erro ao carregar estados</option>';
                console.error('Erro ao carregar estados:', erro);
            }
        }

        // Busca as cidades conforme o estado selecionado
        async function carregarCidades(uf) {
            cidadeSelect.disabled = true;
            cidadeSelect.innerHTML = '<option value="">Carregando cidades...</option>';

            try {
                const resposta = await fetch(
                    `https://servicodados.ibge.gov.br/api/v1/localidades/estados/${uf}/municipios?orderBy=nome`
                );

                if (!resposta.ok) {
                    throw new Error('Não foi possível carregar as cidades.');
                }

                const cidades = await resposta.json();

                cidadeSelect.innerHTML = '<option value="">Selecione uma cidade</option>';

                cidades.forEach(function (cidade) {
                    const opcao = document.createElement('option');

                    opcao.value = cidade.nome;
                    opcao.textContent = cidade.nome;

                    cidadeSelect.appendChild(opcao);
                });

                // Recupera a cidade selecionada anteriormente
                if (cidadeAtual) {
                    cidadeSelect.value = cidadeAtual;
                }

                cidadeSelect.disabled = false;

            } catch (erro) {
                cidadeSelect.innerHTML = '<option value="">Erro ao carregar cidades</option>';
                console.error('Erro ao carregar cidades:', erro);
            }
        }

        // Atualiza as cidades quando o estado mudar
        estadoSelect.addEventListener('change', function () {
            const uf = this.value;

            cidadeSelect.value = '';
            cidadeSelect.innerHTML = '<option value="">Selecione uma cidade</option>';
            cidadeSelect.disabled = !uf;

            if (uf) {
                carregarCidades(uf);
            }
        });

        // Inicializa o carregamento
        carregarEstados();
    });
</script>
