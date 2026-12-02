<?php

namespace App\Livewire\Admin\Configuracoes;

use App\Http\Controllers\Admin\SitemapController;
use App\Models\Configuracoes;
use App\Models\Template;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    use WithFileUploads;

    public ?int $configId = null;

    /** Informações gerais */
    public string $nomedosite = '';
    public string $dominio = '';
    public string $anoDeInicio = '';
    public string $cnpj = '';
    public string $ie = '';
    public string $politicasDePrivacidade = '';

    /** Endereço */
    public string $cep = '';
    public string $uf = '';
    public string $cidade = '';
    public string $bairro = '';
    public string $rua = '';
    public string $num = '';
    public string $complemento = '';

    /** Redes sociais */
    public string $facebook = '';
    public string $twitter = '';
    public string $youtube = '';
    public string $fliccr = '';
    public string $instagram = '';
    public string $vimeo = '';
    public string $linkedin = '';

    /** Contato */
    public string $telefone1 = '';
    public string $telefone2 = '';
    public string $telefone3 = '';
    public string $whatsapp = '';
    public string $email = '';
    public string $email1 = '';
    public string $skype = '';

    /** Mapa */
    public string $mapaGoogle = '';

    /** SEO */
    public string $analyticsView = '';
    public string $tagmanagerId = '';
    public string $descricao = '';
    public string $metatags = '';

    /** Tema */
    public string $tema = '';

    /** Uploads */
    public $metaimg = null;
    public $logomarca = null;
    public $logomarcaAdmin = null;
    public $favicon = null;
    public $marcadagua = null;
    public $imgheader = null;

    /** Datas de geração (em dias) */
    public ?int $diasSitemap = null;
    public ?int $diasFeed = null;

    public ?string $mensagem = null;

    public function mount(): void
    {
        $config = Configuracoes::find(1);

        if (empty($config)) {
            abort(404);
        }

        $this->configId = $config->id;
        $this->preencher($config);
        $this->calcularDatas($config);
    }

    private function preencher(Configuracoes $config): void
    {
        $this->nomedosite = (string) ($config->nomedosite ?? '');
        $this->dominio = (string) ($config->dominio ?? '');
        $this->anoDeInicio = (string) ($config->ano_de_inicio ?? '');
        $this->cnpj = (string) ($config->cnpj ?? '');
        $this->ie = (string) ($config->ie ?? '');
        $this->politicasDePrivacidade = (string) ($config->politicas_de_privacidade ?? '');

        $this->cep = (string) ($config->cep ?? '');
        $this->uf = (string) ($config->uf ?? '');
        $this->cidade = (string) ($config->cidade ?? '');
        $this->bairro = (string) ($config->bairro ?? '');
        $this->rua = (string) ($config->rua ?? '');
        $this->num = (string) ($config->num ?? '');
        $this->complemento = (string) ($config->complemento ?? '');

        $this->facebook = (string) ($config->facebook ?? '');
        $this->twitter = (string) ($config->twitter ?? '');
        $this->youtube = (string) ($config->youtube ?? '');
        $this->fliccr = (string) ($config->fliccr ?? '');
        $this->instagram = (string) ($config->instagram ?? '');
        $this->vimeo = (string) ($config->vimeo ?? '');
        $this->linkedin = (string) ($config->linkedin ?? '');

        $this->telefone1 = (string) ($config->telefone1 ?? '');
        $this->telefone2 = (string) ($config->telefone2 ?? '');
        $this->telefone3 = (string) ($config->telefone3 ?? '');
        $this->whatsapp = (string) ($config->whatsapp ?? '');
        $this->email = (string) ($config->email ?? '');
        $this->email1 = (string) ($config->email1 ?? '');
        $this->skype = (string) ($config->skype ?? '');

        $this->mapaGoogle = (string) ($config->mapa_google ?? '');

        $this->analyticsView = (string) ($config->analytics_view ?? '');
        $this->tagmanagerId = (string) ($config->tagmanager_id ?? '');
        $this->descricao = (string) ($config->descricao ?? '');
        $this->metatags = (string) ($config->metatags ?? '');

        $this->tema = (string) ($config->template ?? '');
    }

    private function calcularDatas(Configuracoes $config): void
    {
        $this->diasSitemap = $config->sitemap_data
            ? (int) Carbon::parse($config->sitemap_data)->diffInDays(now())
            : null;

        $this->diasFeed = $config->rss_data
            ? (int) Carbon::parse($config->rss_data)->diffInDays(now())
            : null;
    }

    public function rules(): array
    {
        return [
            'nomedosite' => 'required|string|max:191',
            'dominio' => 'nullable|string|max:255',
            'anoDeInicio' => 'nullable|digits:4',
            'cnpj' => 'nullable|string|max:20',
            'ie' => 'nullable|string|max:30',
            'politicasDePrivacidade' => 'nullable|string',

            'cep' => 'nullable|string|max:10',
            'uf' => 'nullable|string|max:2',
            'cidade' => 'nullable|string|max:191',
            'bairro' => 'nullable|string|max:191',
            'rua' => 'nullable|string|max:191',
            'num' => 'nullable|string|max:20',
            'complemento' => 'nullable|string|max:191',

            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'fliccr' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'vimeo' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',

            'telefone1' => 'nullable|string|max:20',
            'telefone2' => 'nullable|string|max:20',
            'telefone3' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:191',
            'email1' => 'nullable|email|max:191',
            'skype' => 'nullable|string|max:191',

            'mapaGoogle' => 'nullable|string',

            'analyticsView' => 'nullable|string|max:191',
            'tagmanagerId' => 'nullable|string|max:191',
            'descricao' => 'nullable|string',
            'metatags' => 'nullable|string|max:2000',

            'tema' => 'nullable|string|max:191',

            'metaimg' => 'nullable|image|max:8192',
            'logomarca' => 'nullable|image|max:8192',
            'logomarcaAdmin' => 'nullable|image|max:8192',
            'favicon' => 'nullable|image|max:8192',
            'marcadagua' => 'nullable|image|max:8192',
            'imgheader' => 'nullable|image|max:8192',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'nomedosite' => 'nome do site',
            'dominio' => 'URL do site',
            'anoDeInicio' => 'ano de início',
            'cnpj' => 'CNPJ',
            'ie' => 'inscrição estadual',
            'politicasDePrivacidade' => 'política de privacidade',
            'cep' => 'CEP',
            'uf' => 'estado',
            'cidade' => 'cidade',
            'bairro' => 'bairro',
            'rua' => 'rua',
            'num' => 'número',
            'complemento' => 'complemento',
            'mapaGoogle' => 'mapa do Google',
            'analyticsView' => 'Google Analytics',
            'tagmanagerId' => 'Tag Manager',
            'descricao' => 'descrição do site',
            'metatags' => 'metatags',
            'tema' => 'tema',
            'metaimg' => 'meta imagem',
            'logomarca' => 'logomarca do site',
            'logomarcaAdmin' => 'logomarca do gerenciador',
            'favicon' => 'favicon',
            'marcadagua' => 'marca d\'água',
            'imgheader' => 'topo do site',
        ];
    }

    public function updatedCep(): void
    {
        $digitos = preg_replace('/\D/', '', $this->cep);

        if (strlen($digitos) !== 8) {
            return;
        }

        try {
            $resposta = Http::timeout(5)->get("https://viacep.com.br/ws/{$digitos}/json/");

            if (! $resposta->successful() || $resposta->json('erro')) {
                return;
            }

            $this->rua = (string) $resposta->json('logradouro', $this->rua);
            $this->bairro = (string) $resposta->json('bairro', $this->bairro);
            $this->cidade = (string) $resposta->json('localidade', $this->cidade);
            $this->uf = (string) $resposta->json('uf', $this->uf);
        } catch (\Throwable $e) {
            // Sem conexão: mantém os campos preenchidos manualmente.
        }
    }

    public function updatedMetaimg(): void
    {
        $this->validate(['metaimg' => 'image|max:8192']);
    }

    public function updatedLogomarca(): void
    {
        $this->validate(['logomarca' => 'image|max:8192']);
    }

    public function updatedLogomarcaAdmin(): void
    {
        $this->validate(['logomarcaAdmin' => 'image|max:8192']);
    }

    public function updatedFavicon(): void
    {
        $this->validate(['favicon' => 'image|max:8192']);
    }

    public function updatedMarcadagua(): void
    {
        $this->validate(['marcadagua' => 'image|max:8192']);
    }

    public function updatedImgheader(): void
    {
        $this->validate(['imgheader' => 'image|max:8192']);
    }

    public function salvar()
    {
        $this->validate();

        $config = Configuracoes::findOrFail($this->configId);

        $dados = [
            'nomedosite' => $this->nomedosite,
            'ano_de_inicio' => $this->anoDeInicio !== '' ? $this->anoDeInicio : null,
            'cnpj' => $this->cnpj !== '' ? $this->cnpj : null,
            'ie' => $this->ie !== '' ? $this->ie : null,
            'politicas_de_privacidade' => $this->politicasDePrivacidade !== '' ? $this->politicasDePrivacidade : null,

            'cep' => $this->cep !== '' ? $this->cep : null,
            'uf' => $this->uf !== '' ? $this->uf : null,
            'cidade' => $this->cidade !== '' ? $this->cidade : null,
            'bairro' => $this->bairro !== '' ? $this->bairro : null,
            'rua' => $this->rua !== '' ? $this->rua : null,
            'num' => $this->num !== '' ? $this->num : null,
            'complemento' => $this->complemento !== '' ? $this->complemento : null,

            'facebook' => $this->facebook !== '' ? $this->facebook : null,
            'twitter' => $this->twitter !== '' ? $this->twitter : null,
            'youtube' => $this->youtube !== '' ? $this->youtube : null,
            'fliccr' => $this->fliccr !== '' ? $this->fliccr : null,
            'instagram' => $this->instagram !== '' ? $this->instagram : null,
            'vimeo' => $this->vimeo !== '' ? $this->vimeo : null,
            'linkedin' => $this->linkedin !== '' ? $this->linkedin : null,

            'telefone1' => $this->telefone1 !== '' ? $this->telefone1 : null,
            'telefone2' => $this->telefone2 !== '' ? $this->telefone2 : null,
            'telefone3' => $this->telefone3 !== '' ? $this->telefone3 : null,
            'whatsapp' => $this->whatsapp !== '' ? $this->whatsapp : null,
            'email' => $this->email !== '' ? $this->email : null,
            'email1' => $this->email1 !== '' ? $this->email1 : null,
            'skype' => $this->skype !== '' ? $this->skype : null,

            'mapa_google' => $this->mapaGoogle !== '' ? $this->mapaGoogle : null,

            'analytics_view' => $this->analyticsView !== '' ? $this->analyticsView : null,
            'tagmanager_id' => $this->tagmanagerId !== '' ? $this->tagmanagerId : null,
            'descricao' => $this->descricao !== '' ? $this->descricao : null,
            'metatags' => $this->metatags !== '' ? $this->metatags : null,

            'template' => $this->tema !== '' ? $this->tema : null,
        ];

        // Somente Super Administradores podem alterar a URL do site.
        if ((int) (auth()->user()->superadmin ?? 0) === 1) {
            $dados['dominio'] = $this->dominio !== '' ? $this->dominio : null;
        }

        $config->fill($dados);

        foreach ($this->imagensParaSalvar() as $propriedade => [$campo, $prefixo]) {
            if (! $this->{$propriedade}) {
                continue;
            }

            $this->apagarArquivo($config->{$campo});
            $config->{$campo} = $this->armazenarImagem($this->{$propriedade}, $prefixo);
        }

        $config->save();

        session()->flash('message', 'Configurações atualizadas com sucesso!');
        session()->flash('color', 'success');

        return redirect()->route('configuracoes.editar');
    }

    /**
     * Gera o sitemap reaproveitando o controller existente.
     */
    public function gerarSitemap(): void
    {
        try {
            app(SitemapController::class)->gerarxml(request());

            $config = Configuracoes::findOrFail($this->configId);
            $this->calcularDatas($config);

            $this->mensagem = 'Sitemap atualizado com sucesso!';
        } catch (\Throwable $e) {
            $this->addError('sitemap', 'Não foi possível gerar o sitemap. Verifique as credenciais do storage.');
        }
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    private function imagensParaSalvar(): array
    {
        return [
            'metaimg' => ['metaimg', 'metaimg'],
            'logomarca' => ['logomarca', 'logomarca'],
            'logomarcaAdmin' => ['logomarca_admin', 'logomarca-admin'],
            'favicon' => ['favicon', 'favicon'],
            'marcadagua' => ['marcadagua', 'marcadagua'],
            'imgheader' => ['imgheader', 'imgheader'],
        ];
    }

    private function armazenarImagem($arquivo, string $prefixo): string
    {
        return $arquivo->storeAs(
            config('filesystems.prefixo') . 'configuracoes',
            $prefixo . '-' . Str::slug($this->nomedosite) . '.' . $arquivo->extension()
        );
    }

    private function apagarArquivo(?string $caminho): void
    {
        if (! empty($caminho)) {
            Storage::delete($caminho);
        }
    }

    private function qrCodeSvg(): string
    {
        $url = $this->dominio !== '' ? $this->dominio : (string) config('app.url');

        try {
            $renderer = new ImageRenderer(new RendererStyle(180, 2), new SvgImageBackEnd());

            return (new Writer($renderer))->writeString($url);
        } catch (\Throwable $e) {
            // URL inválida: devolve um SVG vazio.
            return '';
        }
    }

    public function render()
    {
        $config = Configuracoes::findOrFail($this->configId);

        $templates = Template::query()
            ->available()
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('livewire.admin.configuracoes.form', [
            'config' => $config,
            'templates' => $templates,
            'qrCode' => $this->qrCodeSvg(),
        ]);
    }
}
