@section('title', 'Confirmar senha')

<div>
<div class="mb-6 text-center">
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-amber-100 text-xl text-amber-600">
        <i class="fas fa-user-shield"></i>
    </span>
    <h1 class="mt-4 text-xl font-semibold text-gray-900">Confirme sua senha</h1>
    <p class="mt-1 text-sm text-gray-500">
        Por segurança, confirme sua senha para continuar como
        <strong class="text-gray-700">{{ auth()->user()->name ?? auth()->user()->email }}</strong>.
    </p>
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

<form wire:submit="confirmar" class="space-y-4">
    <div x-data="{ mostrar: false }">
        <label class="form-label" for="password">Senha</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                <i class="fas fa-lock"></i>
            </span>
            <input
                id="password"
                x-bind:type="mostrar ? 'text' : 'password'"
                wire:model="password"
                class="form-input pl-10 pr-10"
                placeholder="Sua senha atual"
                autocomplete="current-password"
                autofocus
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

    <button type="submit" class="btn btn-primary w-full" wire:loading.attr="disabled">
        <span wire:loading.remove wire:target="confirmar">
            <i class="fas fa-check"></i> Confirmar
        </span>
        <span wire:loading wire:target="confirmar">
            <i class="fas fa-spinner fa-spin"></i> Confirmando...
        </span>
    </button>
</form>

<p class="mt-6 text-center text-xs">
    <a href="{{ route('password.request') }}" class="text-gray-500 hover:underline">
        Esqueci minha senha
    </a>
</p>
</div>
