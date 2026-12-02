<?php

namespace App\Livewire\Admin;

use Analytics;
use App\Models\Apartamento;
use App\Models\Newsletter;
use App\Models\NewsletterCat;
use App\Models\Post;
use App\Models\Reservas;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Analytics\Period;

#[Layout('admin.layouts.app')]
class Dashboard extends Component
{
    /**
     * Paleta usada nos gráficos de rosca.
     */
    private const CORES = [
        '#FF6600',
        '#105595',
        '#B5876D',
        '#2D3E50',
        '#36A2EB',
        '#4BC0C0',
        '#8EC63D',
        '#E98BA5',
        '#EBCF7F',
        '#9CA3AF',
    ];

    public function render()
    {
        // Reservas
        $reservasPendentes = Reservas::available()->count();
        $reservasFinalizadas = Reservas::unavailable()->count();
        $reservasTotal = Reservas::count();

        // Apartamentos
        $apartamentosAvailable = Apartamento::available()->count();
        $apartamentosUnavailable = Apartamento::unavailable()->count();
        $apartamentosTop = Apartamento::query()
            ->orderBy('views', 'DESC')
            ->limit(6)
            ->available()
            ->get();
        $apartamentosTotalViews = (int) $apartamentosTop->sum('views');

        // Clientes e time
        $clientesAvailable = User::where('client', 1)->available()->count();
        $clientesUnavailable = User::where('client', 1)->unavailable()->count();
        $time = User::where('admin', 1)->orWhere('editor', 1)->count();

        // Newsletter
        $listas = NewsletterCat::count();
        $emails = Newsletter::count();
        $envios = (int) Newsletter::sum('count');

        // Posts
        $postsArtigos = Post::where('tipo', 'artigo')->count();
        $postsPaginas = Post::where('tipo', 'pagina')->count();
        $postsNoticias = Post::where('tipo', 'noticia')->count();

        $artigosTop = Post::query()
            ->orderBy('views', 'DESC')
            ->where('tipo', 'artigo')
            ->limit(6)
            ->postson()
            ->get();
        $artigosTotalViews = (int) $artigosTop->sum('views');

        $paginasTop = Post::query()
            ->orderBy('views', 'DESC')
            ->where('tipo', 'pagina')
            ->limit(6)
            ->postson()
            ->get();
        $paginasTotalViews = (int) $paginasTop->sum('views');

        // Google Analytics (tolerante a falhas de credenciais/rede)
        $analyticsData = collect();
        $topBrowser = collect();
        $analyticsErro = null;

        try {
            $analyticsData = Analytics::get(
                Period::months(6),
                metrics: ['totalUsers', 'sessions', 'screenPageViews'],
                dimensions: ['month']
            );

            $topBrowser = Analytics::fetchTopBrowsers(Period::months(5), 10);
        } catch (\Throwable $e) {
            $analyticsErro = 'Não foi possível carregar os dados do Google Analytics.';
        }

        $meses = $this->mesesDoAnalytics($analyticsData);

        $navegadores = collect($topBrowser)
            ->map(fn ($item, $indice) => [
                'rotulo' => (string) data_get($item, 'browser', 'Desconhecido'),
                'valor' => (int) data_get($item, 'screenPageViews', 0),
                'cor' => self::CORES[$indice % count(self::CORES)],
            ])
            ->filter(fn (array $item) => $item['valor'] > 0)
            ->values()
            ->all();

        $usuarios = [
            ['rotulo' => 'Clientes ativos', 'valor' => $clientesAvailable, 'cor' => '#36A2EB'],
            ['rotulo' => 'Clientes inativos', 'valor' => $clientesUnavailable, 'cor' => '#4BC0C0'],
            ['rotulo' => 'Time', 'valor' => $time, 'cor' => '#FF6384'],
        ];

        $posts = [
            ['rotulo' => 'Artigos', 'valor' => $postsArtigos, 'cor' => '#8EC63D'],
            ['rotulo' => 'Páginas', 'valor' => $postsPaginas, 'cor' => '#60BA47'],
            ['rotulo' => 'Notícias', 'valor' => $postsNoticias, 'cor' => '#69BD63'],
        ];

        return view('livewire.admin.dashboard', [
            'reservasPendentes' => $reservasPendentes,
            'reservasFinalizadas' => $reservasFinalizadas,
            'reservasTotal' => $reservasTotal,

            'apartamentosAvailable' => $apartamentosAvailable,
            'apartamentosUnavailable' => $apartamentosUnavailable,
            'apartamentosTop' => $apartamentosTop,
            'apartamentosTotalViews' => $apartamentosTotalViews,

            'clientesAvailable' => $clientesAvailable,
            'clientesUnavailable' => $clientesUnavailable,
            'time' => $time,

            'listas' => $listas,
            'emails' => $emails,
            'envios' => $envios,

            'postsArtigos' => $postsArtigos,
            'postsPaginas' => $postsPaginas,
            'postsNoticias' => $postsNoticias,
            'artigosTop' => $artigosTop,
            'artigosTotalViews' => $artigosTotalViews,
            'paginasTop' => $paginasTop,
            'paginasTotalViews' => $paginasTotalViews,

            'analyticsErro' => $analyticsErro,
            'meses' => $meses,
            'navegadores' => $navegadores,
            'usuarios' => $usuarios,
            'posts' => $posts,

            'gradienteNavegadores' => $this->gradienteDonut($navegadores),
            'gradienteUsuarios' => $this->gradienteDonut($usuarios),
            'gradientePosts' => $this->gradienteDonut($posts),
        ]);
    }

    /**
     * Converte as linhas do Analytics em meses em ordem cronológica,
     * já com o rótulo e as alturas usadas no gráfico de barras.
     */
    private function mesesDoAnalytics(Collection $dados): Collection
    {
        $meses = $dados
            ->map(fn ($item) => [
                'chave' => (string) data_get($item, 'month', ''),
                'rotulo' => $this->rotuloMes((string) data_get($item, 'month', '')),
                'usuarios' => (int) data_get($item, 'totalUsers', 0),
                'sessoes' => (int) data_get($item, 'sessions', 0),
            ])
            // A dimensão "month" vem no formato AAAAMM, que ordena como texto.
            ->sortBy('chave')
            ->values();

        $maxVisitas = max(1, (int) $meses->max(fn ($mes) => max($mes['usuarios'], $mes['sessoes'])));

        return $meses
            ->map(function (array $mes) use ($maxVisitas): array {
                $mes['alturaUsuarios'] = $mes['usuarios'] > 0 ? max(3, (int) round($mes['usuarios'] / $maxVisitas * 100)) : 0;
                $mes['alturaSessoes'] = $mes['sessoes'] > 0 ? max(3, (int) round($mes['sessoes'] / $maxVisitas * 100)) : 0;

                unset($mes['chave']);

                return $mes;
            })
            ->values();
    }

    private function rotuloMes(string $chave): string
    {
        if (preg_match('/^(\d{4})(\d{2})$/', $chave, $partes)) {
            return $partes[2] . '/' . $partes[1];
        }

        return 'Mês/' . $chave;
    }

    /**
     * Monta o CSS de um gráfico de rosca com conic-gradient (sem Chart.js/jQuery).
     *
     * @param array<int, array{rotulo: string, valor: int, cor: string}> $itens
     */
    private function gradienteDonut(array $itens): string
    {
        $total = array_sum(array_column($itens, 'valor'));

        if ($total <= 0) {
            return 'background-color: #e5e7eb;';
        }

        $partes = [];
        $acumulado = 0.0;

        foreach ($itens as $item) {
            $inicio = ($acumulado / $total) * 100;
            $acumulado += $item['valor'];
            $fim = ($acumulado / $total) * 100;

            $partes[] = sprintf('%s %.2f%% %.2f%%', $item['cor'], $inicio, $fim);
        }

        return 'background: conic-gradient(' . implode(', ', $partes) . ');';
    }
}
