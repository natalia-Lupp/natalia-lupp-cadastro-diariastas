<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servico extends Model
{
    protected $fillable = ['nome'];

    public function diaristas(): BelongsToMany
    {
        return $this->belongsToMany(Diarista::class);
    }
}