<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diarista extends Model
{
    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'cidade',
          'estado',
        'disponibilidade',
        'descricao',
        'foto'
    ];
}