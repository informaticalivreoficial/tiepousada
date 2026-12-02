<?php

namespace App\Livewire\Admin\Usuarios;

use App\Models\User;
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

    public ?int $usuarioId = null;

    public string $name = '';

    public string $nasc = '';

    public string $genero = 'masculino';

    public string $estadoCivil = 'solteiro';

    public string $cpf = '';

    public string $rg = '';

    public string $rgExpedicao = '';

    public string $naturalidade = '';

    public bool $editor = false;

    public bool $admin = false;

    public bool $client = false;

    public bool $superadmin = false;

    public string $cep = '';

    public string $uf = '';

    public string $cidade = '';

    public string $bairro = '';

    public string $rua = '';

    public string $num = '';

    public string $complemento = '';

    public string $telefone = '';

    public string $celular = '';

    public string $whatsapp = '';

    public string $email = '';

    public string $email1 = '';

    public string $telegram = '';

    public string $facebook = '';

    public string $twitter = '';

    public string $youtube = '';

    public string $fliccr = '';

    public string $instagram = '';

    public string $vimeo = '';

    public string $linkedin = '';

    public string $password = '';

    public $avatar = null;

    public ?string $avatarAtual = null;

    public ?string $mensagem = null;

    public function mount(?string $id = null): void
    {
        if (empty($id)) {
            return;
        }

        $usuario = User::find($id);

        if (empty($usuario)) {
            return;
        }

        // Super Administradores só podem ser editados por outro Super Administrador.
        if ((int) $usuario->superadmin === 1 && (int) (auth()->user()->superadmin ?? 0) !== 1) {
            abort(403);
        }

        $this->usuarioId = $usuario->id;
        $this->name = (string) $usuario->name;
        $this->nasc = (string) ($usuario->nasc ?? '');
        $this->genero = (string) ($usuario->genero ?: 'masculino');
        $this->estadoCivil = (string) ($usuario->estado_civil ?: 'solteiro');
        $this->cpf = (string) ($usuario->cpf ?? '');
        $this->rg = (string) ($usuario->rg ?? '');
        $this->rgExpedicao = (string) ($usuario->rg_expedicao ?? '');
        $this->naturalidade = (string) ($usuario->naturalidade ?? '');
        $this->editor = (int) $usuario->getRawOriginal('editor') === 1;
        $this->admin = (int) $usuario->getRawOriginal('admin') === 1;
        $this->client = (int) $usuario->getRawOriginal('client') === 1;
        $this->superadmin = (int) $usuario->getRawOriginal('superadmin') === 1;
        $this->cep = (string) ($usuario->cep ?? '');
        $this->uf = (string) ($usuario->uf ?? '');
        $this->cidade = (string) ($usuario->cidade ?? '');
        $this->bairro = (string) ($usuario->bairro ?? '');
        $this->rua = (string) ($usuario->rua ?? '');
        $this->num = (string) ($usuario->num ?? '');
        $this->complemento = (string) ($usuario->complemento ?? '');
        $this->telefone = (string) ($usuario->telefone ?? '');
        $this->celular = (string) ($usuario->celular ?? '');
        $this->whatsapp = (string) ($usuario->whatsapp ?? '');
        $this->email = (string) ($usuario->email ?? '');
        $this->email1 = (string) ($usuario->email1 ?? '');
        $this->telegram = (string) ($usuario->telegram ?? '');
        $this->facebook = (string) ($usuario->facebook ?? '');
        $this->twitter = (string) ($usuario->twitter ?? '');
        $this->youtube = (string) ($usuario->youtube ?? '');
        $this->fliccr = (string) ($usuario->fliccr ?? '');
        $this->instagram = (string) ($usuario->instagram ?? '');
        $this->vimeo = (string) ($usuario->vimeo ?? '');
        $this->linkedin = (string) ($usuario->linkedin ?? '');
        $this->avatarAtual = $usuario->avatar;
    }

    public function rules(): array
    {
        $regras = [
            'name' => 'required|string|min:3|max:191',
            'nasc' => 'required|date_format:d/m/Y',
            'genero' => 'required|in:masculino,feminino',
            'estadoCivil' => 'required|in:casado,separado,solteiro,divorciado,viuvo',
            'cpf' => [
                'required',
                'string',
                function (string $attribute, $value, \Closure $fail) {
                    $digitos = preg_replace('/\D/', '', (string) $value);

                    if (strlen($digitos) !== 11) {
                        $fail('Informe um CPF com 11 dígitos.');

                        return;
                    }

                    $consulta = User::where('cpf', $digitos);

                    if ($this->usuarioId) {
                        $consulta->where('id', '!=', $this->usuarioId);
                    }

                    if ($consulta->exists()) {
                        $fail('Este CPF já está cadastrado.');
                    }
                },
            ],
            'email' => 'required|email|max:191|unique:users,email' . ($this->usuarioId ? ',' . $this->usuarioId : ''),
            'celular' => 'required|string|max:20',
            'avatar' => 'nullable|image|max:4096',
            'password' => $this->usuarioId ? 'nullable|string|min:6' : 'required|string|min:6',
        ];

        return $regras;
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => 'nome',
            'nasc' => 'data de nascimento',
            'genero' => 'gênero',
            'estadoCivil' => 'estado civil',
            'cpf' => 'CPF',
            'email' => 'e-mail',
            'celular' => 'celular',
            'avatar' => 'avatar',
            'password' => 'senha',
        ];
    }

    public function updatedAvatar(): void
    {
        $this->validate(['avatar' => 'image|max:4096']);
    }

    /**
     * Preenche o endereço a partir do CEP (ViaCEP), sem jQuery/AJAX no navegador.
     */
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

    public function salvar()
    {
        $this->validate();

        if (! $this->editor && ! $this->admin && ! $this->client && ! $this->superadmin) {
            $this->client = true;
        }

        $dados = [
            'name' => $this->name,
            'nasc' => $this->nasc,
            'genero' => $this->genero,
            'estado_civil' => $this->estadoCivil,
            'cpf' => $this->cpf,
            'rg' => $this->rg !== '' ? $this->rg : null,
            'rg_expedicao' => $this->rgExpedicao !== '' ? $this->rgExpedicao : null,
            'naturalidade' => $this->naturalidade !== '' ? $this->naturalidade : null,
            'cep' => $this->cep !== '' ? $this->cep : null,
            'uf' => $this->uf !== '' ? $this->uf : null,
            'cidade' => $this->cidade !== '' ? $this->cidade : null,
            'bairro' => $this->bairro !== '' ? $this->bairro : null,
            'rua' => $this->rua !== '' ? $this->rua : null,
            'num' => $this->num !== '' ? $this->num : null,
            'complemento' => $this->complemento !== '' ? $this->complemento : null,
            'telefone' => $this->telefone !== '' ? $this->telefone : null,
            'celular' => $this->celular,
            'whatsapp' => $this->whatsapp !== '' ? $this->whatsapp : null,
            'email' => $this->email,
            'email1' => $this->email1 !== '' ? $this->email1 : null,
            'telegram' => $this->telegram !== '' ? $this->telegram : null,
            'facebook' => $this->facebook !== '' ? $this->facebook : null,
            'twitter' => $this->twitter !== '' ? $this->twitter : null,
            'youtube' => $this->youtube !== '' ? $this->youtube : null,
            'fliccr' => $this->fliccr !== '' ? $this->fliccr : null,
            'instagram' => $this->instagram !== '' ? $this->instagram : null,
            'vimeo' => $this->vimeo !== '' ? $this->vimeo : null,
            'linkedin' => $this->linkedin !== '' ? $this->linkedin : null,
            'editor' => $this->editor,
            'admin' => $this->admin,
            'client' => $this->client,
        ];

        $atorEhSuperadmin = (int) (auth()->user()->superadmin ?? 0) === 1;

        if ($this->usuarioId) {
            // Só um Super Administrador pode conceder/remover o perfil de Super Administrador.
            if ($atorEhSuperadmin) {
                $dados['superadmin'] = $this->superadmin;
            }

            // Somente Super Administrador pode redefinir a senha de outro usuário.
            if ($atorEhSuperadmin && $this->password !== '') {
                $dados['password'] = $this->password;
            }

            $usuario = User::findOrFail($this->usuarioId);

            if ($this->avatar) {
                if (! empty($usuario->avatar)) {
                    Storage::delete($usuario->avatar);
                }

                $dados['avatar'] = $this->armazenarAvatar();
            }

            $usuario->fill($dados);
            $usuario->save();

            $mensagem = 'Usuário atualizado com sucesso!';
        } else {
            $dados['superadmin'] = $atorEhSuperadmin ? $this->superadmin : false;
            $dados['status'] = 1;
            $dados['password'] = $this->password;

            $usuario = User::create($dados);

            if ($this->avatar) {
                $usuario->avatar = $this->armazenarAvatar();
                $usuario->save();
            }

            $mensagem = 'Usuário cadastrado com sucesso!';
        }

        session()->flash('message', $mensagem);
        session()->flash('color', 'success');

        return redirect()->route('users.edit', ['id' => $usuario->id]);
    }

    public function removerAvatar(): void
    {
        if (empty($this->usuarioId)) {
            $this->avatar = null;

            return;
        }

        $usuario = User::findOrFail($this->usuarioId);

        if (! empty($usuario->avatar)) {
            Storage::delete($usuario->avatar);
            $usuario->avatar = null;
            $usuario->save();
        }

        $this->avatarAtual = null;
        $this->mensagem = 'Avatar removido com sucesso!';
    }

    private function armazenarAvatar(): string
    {
        return $this->avatar->storeAs(
            config('filesystems.prefixo') . 'user',
            Str::slug($this->name) . '-' . str_replace('.', '', microtime(true)) . '.' . $this->avatar->extension()
        );
    }

    public function render()
    {
        $usuario = $this->usuarioId ? User::find($this->usuarioId) : null;

        $avatarUrl = $this->avatar
            ? $this->avatar->temporaryUrl()
            : ($usuario ? Index::avatarUrl($usuario) : asset('backend/assets/images/image.jpg'));

        return view('livewire.admin.usuarios.form', [
            'usuario' => $usuario,
            'avatarUrl' => $avatarUrl,
        ]);
    }
}
