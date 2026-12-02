<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Diarista extends Model
{

 use HasFactory;

    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'cidade',
          'estado',
        'disponibilidade',
        'descricao',
        'foto',
         'valor_diaria',
        'servicos'
    ];
    protected function casts(): array
    {
        return [
            'servicos' => 'array',
            'valor_diaria' => 'decimal:2',
        ];
    }
}