<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Garante que o tema thema-2026 apareça no seletor de Configurações.
     * O `name` precisa ser igual ao nome da pasta em resources/views/web.
     */
    public function up(): void
    {
        $existe = DB::table('templates')->where('name', 'thema-2026')->exists();

        if (! $existe) {
            DB::table('templates')->insert([
                'name' => 'thema-2026',
                'imagem' => null,
                'content' => 'Tema 2026 em Tailwind CSS + Livewire, com o design e as cores do tema default (verde e amarelo).',
                'status' => 1,
                'exclusivo' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('templates')->where('name', 'thema-2026')->delete();
    }
};
