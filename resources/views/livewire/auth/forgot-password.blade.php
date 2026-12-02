@section('title', 'Recuperar senha')

<div>
<div class="mb-6 text-center">
    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-marca-100 text-xl text-marca-600">
        <i class="fas fa-key"></i>
    </span>
    <h1 class="mt-4 text-xl font-semibold text-gray-900">Recuperar senha</h1>
    <p class="mt-1 text-sm text-gray-500">Informe seu e-mail para receber o link de redefinição.</p>
</div>

@if ($enviado && $mensagem)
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

<form wire:submit="enviar" class="space-y-4">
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
                autocomplete="email"
                autofocus
            >
        </div>
        @error('email') <p class="form-error">{{ $message }}</p> @enderror
    </div>

    <button type="submit" class="btn btn-primary w-full" wire:loading.attr="disabled">
        <span wire:loading.remove wire:target="enviar">
            <i class="fas fa-paper-plane"></i> Enviar link
        </span>
        <span wire:loading wire:target="enviar">
            <i class="fas fa-spinner fa-spin"></i> Enviando...
        </span>
    </button>
</form>

<p class="mt-6 text-center text-xs">
    <a href="{{ route('login') }}" class="text-gray-500 hover:underline">
        <i class="fas fa-arrow-left mr-1"></i> Voltar ao login
    </a>
</p>
</div>
