<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Normaliza o nome do tema de 2024.
     *
     * Alguns bancos guardaram "Tema-2024" (com T maiúsculo), mas a pasta
     * existente é resources/views/web/thema-2024. O WebController monta o
     * caminho da view com esse nome, então o valor precisa ser idêntico ao
     * nome da pasta.
     *
     * Usa comparação exata em PHP porque o MySQL/MariaDB, por padrão, compara
     * strings sem diferenciar maiúsculas de minúsculas.
     */
    public function up(): void
    {
        $templates = DB::table('templates')->get(['id', 'name']);
        $existeCorreto = $templates->contains(fn ($template) => $template->name === 'thema-2024');

        foreach ($templates as $template) {
            if ($template->name !== 'Tema-2024') {
                continue;
            }

            if ($existeCorreto) {
                // Já existe o registro correto: remove o duplicado inválido.
                DB::table('templates')->where('id', $template->id)->delete();
            } else {
                // Só existe o inválido: renomeia para o nome da pasta.
                DB::table('templates')->where('id', $template->id)->update([
                    'name' => 'thema-2024',
                    'updated_at' => now(),
                ]);
            }
        }

        $configuracoes = DB::table('configuracoes')->get(['id', 'template']);

        foreach ($configuracoes as $configuracao) {
            if ($configuracao->template === 'Tema-2024') {
                DB::table('configuracoes')->where('id', $configuracao->id)->update([
                    'template' => 'thema-2024',
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // A normalização é irreversível e não deve voltar a quebrar o site.
    }
};
