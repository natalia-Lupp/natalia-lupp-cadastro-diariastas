<?php

namespace Database\Factories;

use App\Models\Diarista;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Diarista>
 */

class DiaristaFactory extends Factory
{
    protected $model = Diarista::class;

    public function definition(): array
    {
        $nomes = [
            'Ana', 'Maria', 'Juliana', 'Fernanda',
            'Patrícia', 'Camila', 'Amanda', 'Mariana',
            'Letícia', 'Beatriz', 'Carolina', 'Gabriela',
            'Rafaela', 'Aline', 'Vanessa', 'Débora',
            'Jéssica', 'Larissa', 'Tatiane', 'Cristiane'
        ];

        $sobrenomes = [
            'Silva', 'Santos', 'Oliveira', 'Souza',
            'Pereira', 'Costa', 'Rodrigues', 'Almeida',
            'Nascimento', 'Lima', 'Araújo', 'Fernandes',
            'Carvalho', 'Gomes', 'Ribeiro', 'Martins',
            'Barbosa', 'Rocha', 'Mendes', 'Ferreira'
        ];

        $estados = [
            'PR', 'SC', 'RS', 'SP', 'RJ',
            'MG', 'BA', 'GO', 'DF', 'PE'
        ];

        $cidadesPorEstado = [
            'PR' => ['Guarapuava', 'Curitiba', 'Londrina', 'Maringá'],
            'SC' => ['Florianópolis', 'Joinville', 'Blumenau'],
            'RS' => ['Porto Alegre', 'Caxias do Sul', 'Pelotas'],
            'SP' => ['São Paulo', 'Campinas', 'Santos'],
            'RJ' => ['Rio de Janeiro', 'Niterói', 'Petrópolis'],
            'MG' => ['Belo Horizonte', 'Uberlândia', 'Juiz de Fora'],
            'BA' => ['Salvador', 'Feira de Santana', 'Ilhéus'],
            'GO' => ['Goiânia', 'Anápolis', 'Rio Verde'],
            'DF' => ['Brasília'],
            'PE' => ['Recife', 'Olinda', 'Caruaru'],
        ];

        // Seleciona um estado aleatório
        $estado = fake()->randomElement($estados);

        // Serviços disponíveis
        $servicosDisponiveis = [
            'Limpeza da casa',
            'Passar roupas',
            'Cozinhar',
            'Lavanderia',
        ];

        // Seleciona de 1 a 4 serviços aleatoriamente
        $servicosSelecionados = fake()->randomElements(
            $servicosDisponiveis,
            fake()->numberBetween(1, count($servicosDisponiveis))
        );

        return [
            'nome' => fake()->randomElement($nomes) . ' ' .
                fake()->randomElement($sobrenomes) . ' ' .
                fake()->randomElement($sobrenomes),

            'email' => fake()->unique()->safeEmail(),

            'telefone' => fake()->numerify('(##) 9####-####'),

            'cidade' => fake()->randomElement($cidadesPorEstado[$estado]),

            'estado' => $estado,

            'disponibilidade' => fake()->randomElement([
                'Manhã',
                'Tarde',
                'Integral'
            ]),

            'descricao' => fake('pt_BR')->sentence(),

            'foto' => null,

            'valor_diaria' => fake()->randomFloat(2, 80, 500),

            'servicos' => $servicosSelecionados,
        ];
    }
}

