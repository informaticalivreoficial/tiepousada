<?php

namespace App\Livewire\Admin\Selos;

use App\Models\Selo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    use WithFileUploads;

    public ?int $seloId = null;

    public string $titulo = '';

    public string $link = '';

    public string $content = '';

    public bool $status = true;

    public $imagem = null;

    public ?string $imagemAtual = null;

    public ?string $mensagem = null;

    public function mount(?Selo $selo = null): void
    {
        if ($selo && $selo->exists) {
            $this->seloId = $selo->id;
            $this->titulo = (string) $selo->titulo;
            $this->link = (string) $selo->link;
            $this->content = (string) $selo->content;
            $this->status = (bool) $selo->status;
            $this->imagemAtual = $selo->imagem;
        }
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|min:3|max:191',
            'link' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'imagem' => 'nullable|image|max:4096',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'imagem' => 'imagem',
        ];
    }

    public function updatedImagem(): void
    {
        $this->validate(['imagem' => 'image|max:4096']);
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'titulo' => $this->titulo,
            'link' => $this->link !== '' ? $this->link : null,
            'content' => $this->content !== '' ? $this->content : null,
            'status' => $this->status ? 1 : 0,
        ];

        if ($this->seloId) {
            $selo = Selo::findOrFail($this->seloId);
            $selo->fill($dados);

            if ($this->imagem) {
                $this->apagarImagem($selo->imagem);
                $selo->imagem = $this->armazenarImagem();
            }

            $selo->save();
            $mensagem = 'Selo atualizado com sucesso!';
        } else {
            $selo = Selo::create($dados);

            if ($this->imagem) {
                $selo->imagem = $this->armazenarImagem();
                $selo->save();
            }

            $mensagem = 'Selo cadastrado com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('selos.edit', ['selo' => $selo->id]);
    }

    public function removerImagemAtual(): void
    {
        if (empty($this->seloId)) {
            return;
        }

        $selo = Selo::findOrFail($this->seloId);

        if (!empty($selo->imagem)) {
            Storage::delete($selo->imagem);
            $selo->imagem = null;
            $selo->save();
        }

        $this->imagemAtual = null;
        $this->mensagem = 'Imagem removida com sucesso!';
    }

    private function armazenarImagem(): string
    {
        return $this->imagem->storeAs(
            config('filesystems.prefixo') . 'selos',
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
        $selo = $this->seloId ? Selo::find($this->seloId) : null;

        $imagemUrl = $this->imagem
            ? $this->imagem->temporaryUrl()
            : ($selo ? $selo->getimagem() : url(asset('backend/assets/images/image.jpg')));

        return view('livewire.admin.selos.form', [
            'selo' => $selo,
            'imagemUrl' => $imagemUrl,
        ]);
    }
}
