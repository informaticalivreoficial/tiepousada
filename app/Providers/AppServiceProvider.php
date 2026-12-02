<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //URL::forceScheme('https');
        Schema::defaultStringLength(191);
        Blade::aliasComponent('admin.components.message', 'message');

        /*
         * Dados globais das views. Carregados sob demanda (no primeiro render)
         * e memorizados, para que comandos artisan como config:cache,
         * route:cache e view:cache não consultem o banco durante o build.
         */
        View::composer('*', function ($view) {
            static $dadosGlobais = null;

            if ($dadosGlobais === null) {
                $configuracoes = \App\Models\Configuracoes::find(1);

                // Garante que o tema salvo corresponda a uma pasta real.
                // Sem isso, um valor como "Tema-2024" (T maiúsculo) derruba
                // o site com "View [web.Tema-2024.home] not found".
                if ($configuracoes) {
                    $tema = (string) $configuracoes->template;

                    if ($tema === '' || ! is_dir(resource_path('views/web/' . $tema))) {
                        \Illuminate\Support\Facades\Log::warning('Tema público inexistente, usando default.', [
                            'template' => $tema,
                        ]);

                        $configuracoes->template = 'default';
                    }
                }

                $dadosGlobais = [
                    //Newsletter FORM
                    'newsletterForm' => \App\Models\NewsletterCat::where('sistema', 1)->where('status', 1)->get(),
                    //Links
                    'Links' => \App\Models\Menu::whereNull('id_pai')->orderby('created_at', 'DESC')
                                    ->available()
                                    ->get(),
                    'configuracoes' => $configuracoes,
                    'gbGallery' => \App\Models\Galeria::available()->inRandomOrder()->limit(3)->get(),
                    'selos' => \App\Models\Selo::orderBy('created_at', 'DESC')->available()->limit(4)->get(),
                ];
            }

            $view->with($dadosGlobais);
        });

        Paginator::useBootstrap();
    }
}