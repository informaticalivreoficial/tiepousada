<?php

namespace App\Livewire\Admin\Avaliacoes;

use App\Models\Avaliacoes;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('admin.layouts.app')]
class Form extends Component
{
    public ?int $avaliacaoId = null;

    public string $name = '';

    public string $email = '';

    public bool $status = true;

    public string $regiao = '';

    public string $uf = '';

    public string $cidade = '';

    public string $questao7Content = '';

    public function mount(?Avaliacoes $avaliacao = null): void
    {
        if ($avaliacao && $avaliacao->exists) {
            $this->avaliacaoId = $avaliacao->id;
            $this->name = (string) $avaliacao->name;
            $this->email = (string) $avaliacao->email;
            $this->status = (int) $avaliacao->status === 1;
            $this->regiao = (string) $avaliacao->regiao;
            $this->uf = (string) $avaliacao->uf;
            $this->cidade = (string) $avaliacao->cidade;
            $this->questao7Content = (string) $avaliacao->questao_7_content;
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|min:3|max:191',
            'email' => 'nullable|email|max:191',
            'status' => 'boolean',
            'regiao' => 'nullable|string|max:191',
            'uf' => 'nullable|string|max:191',
            'cidade' => 'nullable|string|max:191',
            'questao7Content' => 'nullable|string',
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'regiao' => 'região',
            'uf' => 'estado',
            'cidade' => 'cidade',
            'questao7Content' => 'avaliação',
        ];
    }

    public function salvar()
    {
        $this->validate();

        $dados = [
            'name' => $this->name,
            'email' => $this->email !== '' ? $this->email : null,
            'status' => $this->status ? 1 : 0,
            'regiao' => $this->regiao !== '' ? $this->regiao : null,
            'uf' => $this->uf !== '' ? $this->uf : null,
            'cidade' => $this->cidade !== '' ? $this->cidade : null,
            'questao_7_content' => $this->questao7Content !== '' ? $this->questao7Content : null,
        ];

        if ($this->avaliacaoId) {
            $avaliacao = Avaliacoes::findOrFail($this->avaliacaoId);
            $avaliacao->fill($dados);
            $avaliacao->save();

            $mensagem = 'Avaliação atualizada com sucesso!';
        } else {
            $avaliacao = Avaliacoes::create($dados);

            $mensagem = 'Avaliação cadastrada com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('avaliacoes.edit', ['avaliacao' => $avaliacao->id]);
    }

    public function render()
    {
        return view('livewire.admin.avaliacoes.form');
    }
}
