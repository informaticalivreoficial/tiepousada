<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateTableSeeder extends Seeder
{
    /**
     * Registra os temas públicos disponíveis no seletor de Configurações.
     *
     * O campo `name` precisa ser exatamente o nome da pasta em
     * resources/views/web, pois é ele que o WebController usa para montar
     * o caminho das views (web.{template}.{pagina}).
     */
    public function run()
    {
        $templates = [
            [
                'name' => 'default',
                'content' => 'Tema clássico da Pousada do Tié (Bootstrap/jQuery).',
            ],
            [
                'name' => 'thema-2024',
                'content' => 'Tema de 2024, com layout próprio e identidade laranja.',
            ],
            [
                'name' => 'thema-2026',
                'content' => 'Tema 2026 em Tailwind CSS + Livewire, com o design e as cores do tema default (verde e amarelo).',
            ],
        ];

        foreach ($templates as $template) {
            Template::updateOrCreate(
                ['name' => $template['name']],
                [
                    'content' => $template['content'],
                    'status' => 1,
                    'exclusivo' => 0,
                ]
            );
        }

        // Remove o registro antigo "Tema-2024" (T maiúsculo), que não
        // corresponde a nenhuma pasta em resources/views/web.
        Template::all()
            ->filter(fn ($template) => $template->name === 'Tema-2024')
            ->each(fn ($template) => $template->delete());
    }
}
