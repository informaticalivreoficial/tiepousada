@php
    $cor = session('color', 'info');

    $classes = [
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'danger' => 'border-red-200 bg-red-50 text-red-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'orange' => 'border-amber-200 bg-amber-50 text-amber-800',
        'info' => 'border-blue-200 bg-blue-50 text-blue-800',
    ][$cor] ?? 'border-gray-200 bg-gray-50 text-gray-800';
@endphp

@if (session()->has('message'))
    <div
        x-data="{ visivel: true }"
        x-show="visivel"
        x-cloak
        x-transition
        class="mb-4 flex items-start justify-between gap-4 rounded-md border px-4 py-3 text-sm {{ $classes }}"
    >
        <span>{{ session('message') }}</span>
        <button type="button" x-on:click="visivel = false" class="shrink-0 opacity-70 hover:opacity-100" aria-label="Fechar">
            <i class="fas fa-times"></i>
        </button>
    </div>
@endif
