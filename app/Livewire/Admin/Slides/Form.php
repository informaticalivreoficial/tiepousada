<?php

namespace App\Livewire\Admin\Slides;

use App\Models\Slide;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    use WithFileUploads;

    public ?int $slideId = null;

    public string $titulo = '';

    public bool $status = true;

    public string $expira = '';

    public string $categoria = '';

    public string $link = '';

    public string $target = '1';

    public string $content = '';

    public $imagem = null;

    public ?string $imagemAtual = null;

    public ?string $mensagem = null;

    public function mount(?Slide $slide = null): void
    {
        if ($slide && $slide->exists) {
            $this->slideId = $slide->id;
            $this->titulo = (string) $slide->titulo;
            $this->status = (int) $slide->getRawOriginal('status') === 1;
            $this->categoria = (string) $slide->categoria;
            $this->link = (string) $slide->link;
            $this->target = $slide->getRawOriginal('target') !== null ? (string) $slide->getRawOriginal('target') : '1';
            $this->content = (string) $slide->content;
            $this->imagemAtual = $slide->imagem;

            $expira = $slide->getRawOriginal('expira');
            $this->expira = $expira ? Carbon::parse($expira)->format('d/m/Y') : '';
        }
    }

    public function rules(): array
    {
        $rules = [
            'titulo' => 'required|string|min:3|max:191',
            'status' => 'boolean',
            'categoria' => 'nullable|string|max:191',
            'link' => 'nullable|string|max:255',
            'target' => 'nullable|in:0,1',
            'content' => 'nullable|string',
            'imagem' => 'nullable|image|max:8192',
        ];

        if ($this->expira !== '') {
            $rules['expira'] = 'date_format:d/m/Y';
        }

        return $rules;
    }

    protected function validationAttributes(): array
    {
        return [
            'titulo' => 'título',
            'expira' => 'data de expiração',
            'categoria' => 'categoria',
            'link' => 'URL',
            'imagem' => 'imagem',
        ];
    }

    public function updatedImagem(): void
    {
        $this->validate(['imagem' => 'image|max:8192']);
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'titulo' => $this->titulo,
            'status' => $this->status ? 1 : 0,
            'expira' => $this->expira !== '' ? $this->expira : null,
            'categoria' => $this->categoria !== '' ? $this->categoria : null,
            'link' => $this->link !== '' ? $this->link : null,
            'target' => $this->target !== '' ? (int) $this->target : 0,
            'content' => $this->content !== '' ? $this->content : null,
        ];

        if ($this->slideId) {
            $slide = Slide::findOrFail($this->slideId);
            $slide->fill($dados);

            if ($this->imagem) {
                $this->apagarImagem($slide->imagem);
                $slide->imagem = $this->armazenarImagem();
            }

            $slide->save();
            $slide->setSlug();

            $mensagem = 'Slide atualizado com sucesso!';
        } else {
            $slide = Slide::create($dados);
            $slide->setSlug();

            if ($this->imagem) {
                $slide->imagem = $this->armazenarImagem();
                $slide->save();
            }

            $mensagem = 'Slide cadastrado com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('slides.edit', ['slide' => $slide->id]);
    }

    public function removerImagemAtual(): void
    {
        if (empty($this->slideId)) {
            return;
        }

        $slide = Slide::findOrFail($this->slideId);

        if (!empty($slide->imagem)) {
            Storage::delete($slide->imagem);
            $slide->imagem = null;
            $slide->save();
        }

        $this->imagemAtual = null;
        $this->mensagem = 'Imagem removida com sucesso!';
    }

    private function armazenarImagem(): string
    {
        return $this->imagem->storeAs(
            config('filesystems.prefixo') . 'slides',
            Str::slug($this->titulo) . '-' . str_replace('.', '', microtime(true)) . '.' . $this->imagem->extension()
        );
    }

    private function apagarImagem(?string $caminho): void
    {
        if (!empty($caminho)) {
            Storage::delete($caminho);
        }
    }

    public function render()
    {
        $slide = $this->slideId ? Slide::find($this->slideId) : null;

        $imagemUrl = $this->imagem
            ? $this->imagem->temporaryUrl()
            : ($slide ? $slide->getimagem() : url(asset('backend/assets/images/image.jpg')));

        return view('livewire.admin.slides.form', [
            'slide' => $slide,
            'imagemUrl' => $imagemUrl,
        ]);
    }
}
