{{-- Modal de exclusão de usuário (compartilhado entre clientes e time) --}}
@if ($modalExclusao)
    <div
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        wire:click.self="cancelarExclusao"
    >
        <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-exclamation-triangle"></i>
                </span>
                <div>
                    <h3 class="text-base font-semibold text-gray-900">Remover usuário</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        Tem certeza que deseja excluir <b>{{ $nomeParaExcluir }}</b>? Essa ação não pode ser desfeita.
                    </p>

                    @if ($postsVinculados > 0 || $reservasVinculadas > 0)
                        <p class="mt-2 rounded-md bg-amber-50 px-3 py-2 text-sm text-amber-800">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Também serão removidos
                            @if ($postsVinculados > 0)
                                <b>{{ $postsVinculados }} post(s)</b>
                            @endif
                            @if ($postsVinculados > 0 && $reservasVinculadas > 0)
                                e
                            @endif
                            @if ($reservasVinculadas > 0)
                                <b>{{ $reservasVinculadas }} reserva(s)</b>
                            @endif
                            vinculados (exclusão em cascata).
                        </p>
                    @endif
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <button type="button" wire:click="cancelarExclusao" class="btn btn-secondary">
                    Cancelar
                </button>
                <button type="button" wire:click="excluir" wire:loading.attr="disabled" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Excluir agora
                </button>
            </div>
        </div>
    </div>
@endif
