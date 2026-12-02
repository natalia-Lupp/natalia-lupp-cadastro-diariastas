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
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
            ]
        );

        // Novo usuário restrito apenas ao dashboard
        User::updateOrCreate(
            ['email' => 'naoPassa@exemplo.com.br'],
            [
                'name' => 'Apenas Dashboard',
                'role' => 'dashboard_only',
                'password' => 'a12345678',
            ]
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