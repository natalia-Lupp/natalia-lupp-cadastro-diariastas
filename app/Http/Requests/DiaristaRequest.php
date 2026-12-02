<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DiaristaRequest extends FormRequest
{
    /**
     * Define se o usuário está autorizado a realizar a requisição.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define as regras de validação dos campos.
     */
    public function rules(): array
{
    $diarista = $this->route('diarista');

    return [
        'nome' => [
    'required',
    'string',
    'max:255',
    'regex:/^[\p{L}]+(?:\s+[\p{L}]+)*$/u',
],
        'email' => [
            'required',
            'email',
            Rule::unique('diaristas', 'email')->ignore($diarista),
        ],
        'telefone' => [
    'required',
    'regex:/^\([1-9]{2}\) (?:[2-5][0-9]{3}|9[0-9]{4})-[0-9]{4}$/',
],
        'cidade' => 'required|string|max:100',
        'estado' => 'required|string|size:2',
        'disponibilidade' => 'required|string|max:100',
        'descricao' => 'nullable|string',
        'foto' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
    ];
}

public function messages(): array
{
    return [
        'nome.required' => 'O nome é obrigatório.',
        'nome.regex' => 'O nome deve conter somente letras e espaços.',
        'email.required' => 'O e-mail é obrigatório.',
        'email.email' => 'Informe um e-mail válido.',
        'email.unique' => 'Este e-mail já está cadastrado.',
        'telefone.required' => 'O telefone é obrigatório.',
        'telefone.regex' => 'Informe um telefone fixo ou celular válido. Exemplo: (42) 99999-9999.',
        'cidade.required' => 'A cidade é obrigatória.',
        'estado.required' => 'Selecione um estado.',
'estado.size' => 'Selecione uma UF válida.',
        'disponibilidade.required' => 'A disponibilidade é obrigatória.',
        'foto.image' => 'O arquivo enviado deve ser uma imagem.',
'foto.mimes' => 'A foto deve estar no formato JPG, PNG ou WEBP.',
'foto.max' => 'A foto não pode ultrapassar 2 MB.',
        
    ];
}

protected function prepareForValidation(): void
{
    $this->merge([
        'nome' => mb_convert_case(
            trim($this->input('nome', '')),
            MB_CASE_TITLE,
            'UTF-8'
        ),
    ]);
}
}