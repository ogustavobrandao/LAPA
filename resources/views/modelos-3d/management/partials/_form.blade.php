@php
    $editando = isset($modelo);
@endphp

<x-ui.form
    :action="$editando
        ? route('modelos-3d.update', $modelo)
        : route('modelos-3d.store', $animal->slug)"
    :method="$editando ? 'PUT' : 'POST'"
    enctype="multipart/form-data"
    class="mt-6"
>
    <input type="hidden" name="animal_id" value="{{ $animal->id ?? $modelo->animal->id }}">


    <x-ui.surface.header
        :title="$editando ? 'Editar modelo 3D' : 'Adicionar novo modelo'"
        :description="$editando
            ? 'Edite as informações do modelo 3D selecionado.'
            : 'Adicione um novo modelo 3D para o animal selecionado.'"
    />

    <x-ui.surface.body>
        <x-ui.surface.section title="Informações do modelo 3D" description="Preencha as informações do modelo 3D.">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Título --}}
                <div>
                    <x-ui.field name="titulo" label="Título" required>
                        <x-ui.input
                            name="titulo"
                            value="{{ old('titulo', $modelo->titulo ?? '') }}"
                            placeholder="Ex.: Sistema Digestório Bovino"
                            maxlength="255"
                            required
                        />
                    </x-ui.field>
                </div>


                <div>
                    <x-ui.field name="descricao" label="Descrição">
                        <x-ui.input
                            name="descricao"
                            value="{{ old('descricao', $modelo->descricao ?? '') }}"
                            placeholder="Ex.: Modelo 3D do sistema digestório bovino, com destaque para o estômago."
                            maxlength="255"
                        />
                    </x-ui.field>

                </div>

            </div>
            <x-ui.field
                name="ativo"
                label="Disponibilizar modelo publicamente"
            >
                <x-ui.toggle
                    name="ativo"
                    description="Quando desativado, o modelo não será exibido publicamente."
                    :checked="old('ativo', $modelo->ativo ?? true)"
                />
            </x-ui.field>
        </x-ui.surface.section>
        <x-ui.surface.section title="Arquivos do modelo 3D" description="Faça o upload dos arquivos do modelo 3D.">
            <div class="space-y-5 px-6 py-5">

                {{-- Arquivos --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- Arquivo GLB --}}
                    <div>
                        <x-ui.field name="arquivo" label="Arquivo do modelo 3D (.glb)" required>
                            <x-ui.file-upload
                                name="arquivo"
                                accept=".glb"
                                :required="!$editando"
                                :current-file="$modelo?->arquivo_path
                                    ? basename($modelo->arquivo_path)
                                    : null"
                                title="Selecione o arquivo .glb"
                                hint="Formato: .glb (máx. 100 MB)"
                            />
                        </x-ui.field>
                    </div>
                    <div>
                        <x-ui.field name="preview_image" label="Imagem de pré-visualização" required>
                            <x-ui.file-upload
                                name="preview_image"
                                accept="image/jpeg,image/png,image/webp"
                                :required="!$editando"
                                icon="fa-regular fa-image"
                                :current-file="$modelo?->preview_image_path
                                    ? basename($modelo->preview_image_path)
                                    : null"
                                :preview-url="$modelo?->preview_image_path
                                    ? asset('storage/' . $modelo->preview_image_path)
                                    : null"
                                title="Selecione uma imagem"
                                hint="PNG, JPG (máx. 5 MB)"
                            />
                        </x-ui.field>
                    </div>
                </div>
            </div>
        </x-ui.surface.section>

    </x-ui.surface.body>

    {{-- Rodapé --}}
    <div
        class="flex flex-wrap items-center justify-end gap-3
               border-t border-slate-100 bg-slate-50/50 px-6 py-4"
    >
        @if ($editando)
            <a
                href="{{ route('modelos-3d.manage', ['animal' => $modelo->animal->slug]) }}"
                class="inline-flex items-center justify-center gap-2
                       rounded-lg border border-slate-300 bg-white
                       px-4 py-2.5 text-sm font-semibold text-slate-700
                       transition hover:bg-slate-100"
            >
                <i class="fa-solid fa-xmark"></i>
                Cancelar edição
            </a>
        @else
            <button
                type="reset"
                class="inline-flex items-center justify-center gap-2
                       rounded-lg border border-emerald-200 bg-white
                       px-4 py-2.5 text-sm font-semibold text-emerald-800
                       cursor-pointer transition hover:bg-emerald-50"
            >
                <i class="fa-solid fa-rotate-right"></i>
                Limpar
            </button>
        @endif

        <button
            type="submit"
            class="inline-flex items-center justify-center gap-2
                   rounded-lg bg-emerald-800 px-5 py-2.5
                   text-sm font-semibold text-white cursor-pointer
                   transition hover:bg-emerald-900"
        >
            <i class="fa-solid {{ $editando ? 'fa-floppy-disk' : 'fa-plus' }}"></i>

            {{ $editando ? 'Salvar alterações' : 'Adicionar modelo à lista' }}
        </button>
    </div>
</x-ui.form>


<script>
    document.addEventListener('change', (event) => {
        const input = event.target;

        if (!input.matches('input[type="file"][data-file-upload]')) {
            return;
        }

        const container = input.closest('label').parentElement;
        const filename = container.querySelector('[data-file-name]');
        const file = input.files?.[0];

        if (!filename) return;

        filename.textContent = file?.name ?? '';
        filename.classList.toggle('hidden', !file);
    });
</script>
