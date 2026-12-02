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
        'nome' => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            Rule::unique('diaristas', 'email')->ignore($diarista),
        ],
        'telefone' => 'required|string|max:20',
        'cidade' => 'required|string|max:100',
        'disponibilidade' => 'required|string|max:100',
        'descricao' => 'nullable|string',
    ];
}
}