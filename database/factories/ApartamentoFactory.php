<?php

namespace Database\Factories;

use App\Models\Apartamento;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ApartamentoFactory extends Factory
{
    protected $model = Apartamento::class;

    public function definition(): array
    {
        $faker = fake('pt_BR');
        $titulo = $faker->randomElement(['Suíte', 'Apartamento', 'Chalé', 'Quarto'])
            . ' ' . $faker->unique()->numberBetween(1, 9999);

        return [
            'titulo' => $titulo,
            'slug' => Str::slug($titulo),
            'status' => 1,
            'headline' => $faker->sentence(6),
            'metatags' => implode(', ', $faker->words(6)),
            'descricao' => '<p>' . $faker->paragraph(4) . '</p>',
            'notasadicionais' => 'Os valores podem ser alterados sem aviso prévio.',
            'exibirmarcadagua' => false,
            'youtube_video' => null,
            'views' => $faker->numberBetween(0, 800),
            'exibir_valores' => true,
            'exibir_home' => $faker->boolean(70),
            'dormitorios' => $faker->numberBetween(1, 4),
            'valor_cafe' => $this->valorEmReais(90, 380),
            'valor_cafe_almoco' => $this->valorEmReais(50, 180),
            'valor_cafe_janta' => $this->valorEmReais(50, 180),
            'valor_cri_0_5' => $this->valorEmReais(0, 80),
            'ar_condicionado' => $faker->boolean(85),
            'cafe_manha' => $faker->boolean(90),
            'cofre_individual' => $faker->boolean(60),
            'frigobar' => $faker->boolean(75),
            'servico_quarto' => $faker->boolean(50),
            'telefone' => $faker->boolean(60),
            'estacionamento' => $faker->boolean(80),
            'espaco_fitness' => $faker->boolean(30),
            'lareira' => $faker->boolean(15),
            'elevador' => $faker->boolean(40),
            'vista_para_mar' => $faker->boolean(45),
            'ventilador_teto' => $faker->boolean(50),
            'wifi' => $faker->boolean(95),
            'ducha_com_aquecimento' => $faker->boolean(70),
        ];
    }

    /**
     * Apartamento desativado e fora da home.
     */
    public function inativo(): static
    {
        return $this->state(fn () => [
            'status' => 0,
            'exibir_home' => false,
        ]);
    }

    /**
     * Os mutators de valores esperam o formato brasileiro (ex.: "380,00").
     */
    private function valorEmReais(float $minimo, float $maximo): string
    {
        return number_format(fake('pt_BR')->randomFloat(2, $minimo, $maximo), 2, ',', '.');
    }
}
