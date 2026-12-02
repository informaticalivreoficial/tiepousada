@section('title', 'Nova senha')

<div>
<div class="mb-6 text-center">
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-marca-100 text-xl text-marca-600">
        <i class="fas fa-lock"></i>
    </span>
    <h1 class="mt-4 text-xl font-semibold text-gray-900">Definir nova senha</h1>
    <p class="mt-1 text-sm text-gray-500">Escolha uma senha forte para proteger sua conta.</p>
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

<form wire:submit="redefinir" class="space-y-4" x-data="{ mostrar: false }">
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
                class="form-input bg-gray-50 pl-10 text-gray-500"
                autocomplete="email"
                readonly
            >
        </div>
        @error('email') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label" for="password">Nova senha</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                <i class="fas fa-lock"></i>
            </span>
            <input
                id="password"
                x-bind:type="mostrar ? 'text' : 'password'"
                wire:model="password"
                class="form-input pl-10"
                placeholder="Mínimo de 8 caracteres"
                autocomplete="new-password"
                autofocus
            >
        </div>
        @error('password') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label" for="password_confirmation">Confirme a nova senha</label>
        <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                <i class="fas fa-lock"></i>
            </span>
            <input
                id="password_confirmation"
                x-bind:type="mostrar ? 'text' : 'password'"
                wire:model="password_confirmation"
                class="form-input pl-10"
                placeholder="Repita a nova senha"
                autocomplete="new-password"
            >
        </div>
    </div>

    <label class="flex items-center gap-2 text-sm text-gray-600">
        <input type="checkbox" x-model="mostrar" class="h-4 w-4 rounded border-gray-300 text-marca-500 focus:ring-marca-500">
        Mostrar senhas
    </label>

    <button type="submit" class="btn btn-primary w-full" wire:loading.attr="disabled">
        <span wire:loading.remove wire:target="redefinir">
            <i class="fas fa-sync-alt"></i> Redefinir senha
        </span>
        <span wire:loading wire:target="redefinir">
            <i class="fas fa-spinner fa-spin"></i> Salvando...
        </span>
    </button>
</form>

<p class="mt-6 text-center text-xs">
    <a href="{{ route('login') }}" class="text-gray-500 hover:underline">
        <i class="fas fa-arrow-left mr-1"></i> Voltar ao login
    </a>
</p>
</div>
