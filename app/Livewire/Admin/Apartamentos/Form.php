<?php

namespace App\Livewire\Admin\Apartamentos;

use App\Models\Apartamento;
use App\Models\ApartamentoGb;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    use WithFileUploads;

    public ?int $apartamentoId = null;

    // Dados cadastrais
    public string $titulo = '';
    public string $dormitorios = '';
    public bool $status = true;
    public bool $exibir_home = false;
    public bool $exibir_valores = false;
    public bool $exibirmarcadagua = false;

    // Valores
    public ?string $valor_cafe = null;
    public ?string $valor_cafe_almoco = null;
    public ?string $valor_cafe_janta = null;
    public ?string $valor_cri_0_5 = null;

    // Conteúdo e SEO
    public string $descricao = '';
    public string $notasadicionais = 'Os valores podem ser alterados sem aviso prévio.';
    public string $metatags = '';
    public string $headline = '';
    public string $youtube_video = '';

    // Estrutura / comodidades
    public bool $ar_condicionado = false;
    public bool $cafe_manha = false;
    public bool $cofre_individual = false;
    public bool $frigobar = false;
    public bool $servico_quarto = false;
    public bool $telefone = false;
    public bool $estacionamento = false;
    public bool $espaco_fitness = false;
    public bool $lareira = false;
    public bool $elevador = false;
    public bool $vista_para_mar = false;
    public bool $ventilador_teto = false;
    public bool $wifi = false;
    public bool $ducha_com_aquecimento = false;

    /** @var array<int, \Livewire\Features\SupportFileUploads\TemporaryUploadedFile> */
    public array $files = [];

    public ?string $mensagem = null;

    public function mount(?Apartamento $apartamento = null): void
    {
        if ($apartamento && $apartamento->exists) {
            $this->apartamentoId = $apartamento->id;
            $this->preencherFormulario($apartamento);
        }
    }

    protected function preencherFormulario(Apartamento $apartamento): void
    {
        $this->titulo = (string) $apartamento->titulo;
        $this->dormitorios = (string) $apartamento->dormitorios;
        $this->status = (bool) $apartamento->status;
        $this->exibir_home = (bool) $apartamento->exibir_home;
        $this->exibir_valores = (bool) $apartamento->exibir_valores;
        $this->exibirmarcadagua = (bool) $apartamento->exibirmarcadagua;

        $this->valor_cafe = $this->valorFormatado($apartamento->valor_cafe);
        $this->valor_cafe_almoco = $this->valorFormatado($apartamento->valor_cafe_almoco);
        $this->valor_cafe_janta = $this->valorFormatado($apartamento->valor_cafe_janta);
        $this->valor_cri_0_5 = $this->valorFormatado($apartamento->valor_cri_0_5);

        $this->descricao = (string) $apartamento->descricao;
        $this->notasadicionais = (string) $apartamento->notasadicionais;
        $this->metatags = (string) $apartamento->metatags;
        $this->headline = (string) $apartamento->headline;
        $this->youtube_video = (string) $apartamento->youtube_video;

        $this->ar_condicionado = (bool) $apartamento->ar_condicionado;
        $this->cafe_manha = (bool) $apartamento->cafe_manha;
        $this->cofre_individual = (bool) $apartamento->cofre_individual;
        $this->frigobar = (bool) $apartamento->frigobar;
        $this->servico_quarto = (bool) $apartamento->servico_quarto;
        $this->telefone = (bool) $apartamento->telefone;
        $this->estacionamento = (bool) $apartamento->estacionamento;
        $this->espaco_fitness = (bool) $apartamento->espaco_fitness;
        $this->lareira = (bool) $apartamento->lareira;
        $this->elevador = (bool) $apartamento->elevador;
        $this->vista_para_mar = (bool) $apartamento->vista_para_mar;
        $this->ventilador_teto = (bool) $apartamento->ventilador_teto;
        $this->wifi = (bool) $apartamento->wifi;
        $this->ducha_com_aquecimento = (bool) $apartamento->ducha_com_aquecimento;
    }

    protected function valorFormatado(?string $valor): ?string
    {
        return empty($valor) ? null : 'R$ ' . $valor;
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'dormitorios' => 'required',
            'files.*' => 'image',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'files.*' => 'arquivo',
        ];
    }

    public function updatedFiles(): void
    {
        $this->validate(['files.*' => 'image']);
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'titulo' => $this->titulo,
            'dormitorios' => $this->dormitorios,
            'status' => $this->status ? 1 : 0,
            'exibir_home' => $this->exibir_home,
            'exibir_valores' => $this->exibir_valores,
            'exibirmarcadagua' => $this->exibirmarcadagua,
            'valor_cafe' => $this->valor_cafe,
            'valor_cafe_almoco' => $this->valor_cafe_almoco,
            'valor_cafe_janta' => $this->valor_cafe_janta,
            'valor_cri_0_5' => $this->valor_cri_0_5,
            'descricao' => $this->descricao,
            'notasadicionais' => $this->notasadicionais,
            'metatags' => $this->metatags,
            'headline' => $this->headline,
            'youtube_video' => $this->youtube_video,
            'ar_condicionado' => $this->ar_condicionado,
            'cafe_manha' => $this->cafe_manha,
            'cofre_individual' => $this->cofre_individual,
            'frigobar' => $this->frigobar,
            'servico_quarto' => $this->servico_quarto,
            'telefone' => $this->telefone,
            'estacionamento' => $this->estacionamento,
            'espaco_fitness' => $this->espaco_fitness,
            'lareira' => $this->lareira,
            'elevador' => $this->elevador,
            'vista_para_mar' => $this->vista_para_mar,
            'ventilador_teto' => $this->ventilador_teto,
            'wifi' => $this->wifi,
            'ducha_com_aquecimento' => $this->ducha_com_aquecimento,
        ];

        if ($this->apartamentoId) {
            $apartamento = Apartamento::findOrFail($this->apartamentoId);
            $apartamento->fill($dados);
            $apartamento->save();
            $mensagem = 'Apartamento atualizado com sucesso!';
        } else {
            $apartamento = Apartamento::create($dados);
            $mensagem = 'Apartamento cadastrado com sucesso!';
        }

        $apartamento->setSlug();

        $this->salvarImagens($apartamento);

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('apartamentos.edit', ['apartamento' => $apartamento->id]);
    }

    protected function salvarImagens(Apartamento $apartamento): void
    {
        if (empty($this->files)) {
            return;
        }

        $diretorio = config('filesystems.prefixo') . 'apartamentos/' . $apartamento->id;

        foreach ($this->files as $arquivo) {
            $nome = Str::slug($this->titulo) . '-' . uniqid() . '.' . $arquivo->extension();

            $caminho = $arquivo->storeAs($diretorio, $nome, [
                'disk' => config('filesystems.default'),
            ]);

            ApartamentoGb::create([
                'apartamento' => $apartamento->id,
                'path' => $caminho,
            ]);
        }

        $this->files = [];
    }

    public function removerArquivoSelecionado(int $indice): void
    {
        unset($this->files[$indice]);
        $this->files = array_values($this->files);
    }

    public function definirCapa(int $imagemId): void
    {
        $this->garantirApartamentoExistente();

        $imagem = ApartamentoGb::where('apartamento', $this->apartamentoId)->findOrFail($imagemId);

        ApartamentoGb::where('apartamento', $this->apartamentoId)->update(['cover' => null]);

        $imagem->cover = true;
        $imagem->save();

        $this->mensagem = 'Capa atualizada com sucesso!';
    }

    public function removerImagem(int $imagemId): void
    {
        $this->garantirApartamentoExistente();

        $imagem = ApartamentoGb::where('apartamento', $this->apartamentoId)->findOrFail($imagemId);

        if (!empty($imagem->path)) {
            Storage::delete($imagem->path);
        }

        $imagem->delete();

        $this->mensagem = 'Imagem removida com sucesso!';
    }

    protected function garantirApartamentoExistente(): void
    {
        abort_if(empty($this->apartamentoId), 404);
    }

    public function render()
    {
        $apartamento = $this->apartamentoId
            ? Apartamento::find($this->apartamentoId)
            : null;

        return view('livewire.admin.apartamentos.form', [
            'apartamento' => $apartamento,
            'imagens' => $apartamento ? $apartamento->images()->get() : collect(),
        ]);
    }
}
