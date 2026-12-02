<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
    ];

    protected function casts(): array
    {
        return [
            'valor_diaria' => 'decimal:2',
        ];
    }

    public function servicos(): BelongsToMany
    {
        return $this->belongsToMany(Servico::class);
    }
}