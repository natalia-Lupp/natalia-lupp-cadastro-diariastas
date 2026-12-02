<?php

namespace Database\Seeders;

use App\Models\Diarista;
use App\Models\Servico;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        $servicos = [
            'Limpeza da casa',
            'Passar roupas',
            'Cozinhar',
            'Lavanderia',
        ];

        foreach ($servicos as $nome) {
            Servico::firstOrCreate(['nome' => $nome]);
        }

        Diarista::factory()->count(10)->create();
    }
}