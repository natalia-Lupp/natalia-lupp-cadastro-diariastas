
<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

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

    <div>
        <label class="block font-medium mb-2">E-mail</label>
        <input type="email" name="email"
               value="{{ old('email', $diarista->email ?? '') }}"
               class="w-full border rounded-lg p-3"
               required>

        @error('email')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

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

    <div>
        <label class="block font-medium mb-2">Cidade</label>
        <input type="text" name="cidade"
               value="{{ old('cidade', $diarista->cidade ?? '') }}"
               class="w-full border rounded-lg p-3"
               required>

        @error('cidade')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block font-medium mb-2">Disponibilidade</label>

        <select name="disponibilidade"
                class="w-full border rounded-lg p-3"
                required>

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

    <div class="md:col-span-2">
        <label class="block font-medium mb-2">Descrição (opcional)</label>

        <textarea name="descricao" rows="4"
                  class="w-full border rounded-lg p-3">{{ old('descricao', $diarista->descricao ?? '') }}</textarea>

        @error('descricao')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>

<script>
function mascaraNome(campo) {
    campo.value = campo.value.replace(/[^\p{L}\s]/gu, '');
}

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
</script>