@section('title', 'Entrar')

<div>
@if ($etapa === 'credenciais')
    <div class="mb-6 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-marca-100 text-xl text-marca-600">
            <i class="fas fa-lock"></i>
        </span>
        <h1 class="mt-4 text-xl font-semibold text-gray-900">Acessar o painel</h1>
        <p class="mt-1 text-sm text-gray-500">Informe suas credenciais para continuar.</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="autenticar" class="space-y-4">
        <div>
            <label class="form-label" for="email">E-mail</label>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <i class="fas fa-envelope"></i>
                </span>
                <input
                    id="email"
                    type="email"
                    wire:model="email"
                    class="form-input pl-10"
                    placeholder="seu@email.com"
                    autocomplete="username"
                    autofocus
                >
            </div>
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div x-data="{ mostrar: false }">
            <div class="flex items-center justify-between">
                <label class="form-label" for="password">Senha</label>
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-marca-600 hover:underline">
                    Esqueci minha senha
                </a>
            </div>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <i class="fas fa-lock"></i>
                </span>
                <input
                    id="password"
                    x-bind:type="mostrar ? 'text' : 'password'"
                    wire:model="password"
                    class="form-input pl-10 pr-10"
                    placeholder="Sua senha"
                    autocomplete="current-password"
                >
                <button
                    type="button"
                    x-on:click="mostrar = !mostrar"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                    aria-label="Mostrar ou ocultar senha"
                >
                    <i class="fas" x-bind:class="mostrar ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
            @error('password') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input
                type="checkbox"
                wire:model="remember"
                class="h-4 w-4 rounded border-gray-300 text-marca-500 focus:ring-marca-500"
            >
            Lembrar-me neste dispositivo
        </label>

        <button type="submit" class="btn btn-primary w-full" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="autenticar">
                <i class="fas fa-sign-in-alt"></i> Entrar
            </span>
            <span wire:loading wire:target="autenticar">
                <i class="fas fa-spinner fa-spin"></i> Verificando...
            </span>
        </button>
    </form>
@else
    <div class="mb-6 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-xl text-emerald-600">
            <i class="fas fa-shield-alt"></i>
        </span>
        <h1 class="mt-4 text-xl font-semibold text-gray-900">Confirme seu acesso</h1>
        <p class="mt-1 text-sm text-gray-500">
            Enviamos um código de 6 dígitos para <strong class="text-gray-700">{{ $email }}</strong>.
        </p>
    </div>

    @if ($mensagem)
        <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <i class="fas fa-check-circle mr-1"></i> {{ $mensagem }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="validarCodigo" class="space-y-4">
        <div>
            <label class="form-label" for="codigo">Código de verificação</label>
            <input
                id="codigo"
                type="text"
                inputmode="numeric"
                maxlength="6"
                pattern="[0-9]*"
                wire:model="codigo"
                class="form-input text-center text-2xl font-semibold tracking-[0.5em]"
                placeholder="000000"
                autocomplete="one-time-code"
                autofocus
            >
            @error('codigo') <p class="form-error">{{ $message }}</p> @enderror
            <p class="form-help">O código expira em {{ $validadeMinutos }} minutos.</p>
        </div>

        <button type="submit" class="btn btn-primary w-full" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="validarCodigo">
                <i class="fas fa-check"></i> Validar código
            </span>
            <span wire:loading wire:target="validarCodigo">
                <i class="fas fa-spinner fa-spin"></i> Validando...
            </span>
        </button>
    </form>

    <div class="mt-4 flex items-center justify-between text-xs">
        <button type="button" wire:click="cancelarCodigo" class="text-gray-500 hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Voltar
        </button>

        @if ($segundosReenvio > 0)
            <span wire:poll.5s="atualizarContador" class="text-gray-500">
                Reenviar em {{ $segundosReenvio }}s
            </span>
        @else
            <button type="button" wire:click="reenviarCodigo" class="font-medium text-marca-600 hover:underline" wire:loading.attr="disabled">
                Reenviar código
            </button>
        @endif
    </div>
@endif
</div>
