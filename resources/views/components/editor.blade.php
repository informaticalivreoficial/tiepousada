@props([
    'id' => null,
    'placeholder' => '',
    'height' => '14rem',
])

@php
    $id = $id ?: 'editor-' . \Illuminate\Support\Str::random(8);
    $modelo = $attributes->wire('model');
@endphp

<div
    wire:ignore
    x-data="{
        valor: @entangle($modelo),
        quill: null,
        init() {
            if (! window.Quill || this.quill) {
                return;
            }

            this.quill = new window.Quill(this.$refs.editor, {
                theme: 'snow',
                placeholder: this.$el.dataset.placeholder || '',
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        [{ indent: '-1' }, { indent: '+1' }],
                        [{ align: [] }],
                        ['blockquote', 'link'],
                        ['clean'],
                    ],
                },
            });

            if (this.valor) {
                this.quill.clipboard.dangerouslyPasteHTML(this.valor);
            }

            this.quill.on('text-change', () => {
                const html = this.quill.root.innerHTML;
                this.valor = html === '<p><br></p>' ? '' : html;
            });

            this.$watch('valor', (novo) => {
                if (this.quill.hasFocus()) {
                    return;
                }

                const atual = this.quill.root.innerHTML;
                const novoValor = novo || '';

                if (novoValor !== atual && ! (novoValor === '' && atual === '<p><br></p>')) {
                    this.quill.clipboard.dangerouslyPasteHTML(novoValor);
                }
            });
        },
        destroy() {
            this.quill = null;
        },
    }"
    data-placeholder="{{ $placeholder }}"
    style="--editor-min-height: {{ $height }};"
    {{ $attributes->whereDoesntStartWith('wire:')->merge(['class' => 'editor-quill']) }}
>
    <div x-ref="editor" id="{{ $id }}"></div>
</div>
