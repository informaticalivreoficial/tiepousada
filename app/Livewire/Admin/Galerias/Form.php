<?php

namespace App\Livewire\Admin\Galerias;

use App\Models\Galeria;
use App\Models\GaleriaGb;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    use WithFileUploads;

    public ?int $galeriaId = null;

    public string $titulo = '';

    public bool $status = true;

    public string $content = '';

    public array $files = [];

    public ?string $mensagem = null;

    public function mount(?Galeria $galeria = null): void
    {
        if ($galeria && $galeria->exists) {
            $this->galeriaId = $galeria->id;
            $this->titulo = (string) $galeria->titulo;
            $this->status = (int) $galeria->getRawOriginal('status') === 1;
            $this->content = (string) $galeria->content;
        }
    }

    public function rules(): array
    {
        return [
            'titulo' => 'required|string|min:3|max:191',
            'status' => 'boolean',
            'content' => 'nullable|string',
            'files' => 'nullable|array',
            'files.*' => 'image|max:8192',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'titulo' => 'título',
            'files' => 'imagens',
            'files.*' => 'imagem',
        ];
    }

    public function updatedFiles(): void
    {
        $this->validate(['files.*' => 'image|max:8192']);
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'titulo' => $this->titulo,
            'status' => $this->status ? 1 : 0,
            'content' => $this->content !== '' ? $this->content : null,
        ];

        if ($this->galeriaId) {
            $galeria = Galeria::findOrFail($this->galeriaId);
            $galeria->fill($dados);
            $galeria->save();
            $galeria->setSlug();

            $mensagem = 'Galeria atualizada com sucesso!';
        } else {
            $galeria = Galeria::create($dados);
            $galeria->setSlug();

            $mensagem = 'Galeria cadastrada com sucesso!';
        }

        $this->armazenarArquivos($galeria);

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('galerias.edit', ['galeria' => $galeria->id]);
    }

    public function definirCapa(int $imagemId): void
    {
        if (empty($this->galeriaId)) {
            return;
        }

        $imagem = GaleriaGb::where('galeria', $this->galeriaId)->findOrFail($imagemId);

        GaleriaGb::where('galeria', $this->galeriaId)->update(['cover' => null]);

        $imagem->cover = 1;
        $imagem->save();

        $this->mensagem = 'Capa atualizada com sucesso!';
    }

    public function removerImagem(int $imagemId): void
    {
        if (empty($this->galeriaId)) {
            return;
        }

        $imagem = GaleriaGb::where('galeria', $this->galeriaId)->find($imagemId);

        if (empty($imagem)) {
            return;
        }

        if (!empty($imagem->path)) {
            Storage::delete($imagem->path);
        }

        $imagem->delete();

        $this->mensagem = 'Imagem removida com sucesso!';
    }

    private function armazenarArquivos(Galeria $galeria): void
    {
        if (empty($this->files)) {
            return;
        }

        $temCapa = GaleriaGb::where('galeria', $galeria->id)->where('cover', 1)->exists();

        foreach (array_values($this->files) as $indice => $arquivo) {
            $galeriaGb = new GaleriaGb();
            $galeriaGb->galeria = $galeria->id;
            $galeriaGb->path = $arquivo->storeAs(
                config('filesystems.prefixo') . 'galerias/' . $galeria->id,
                Str::slug($this->titulo) . '-' . str_replace('.', '', microtime(true)) . '-' . $indice . '.' . $arquivo->extension()
            );

            if (!$temCapa && $indice === 0) {
                $galeriaGb->cover = 1;
                $temCapa = true;
            }

            $galeriaGb->save();
        }

        $this->files = [];
    }

    public function render()
    {
        $galeria = $this->galeriaId
            ? Galeria::with('images')->find($this->galeriaId)
            : null;

        return view('livewire.admin.galerias.form', [
            'galeria' => $galeria,
        ]);
    }
}
