<x-ui.surface class="mt-6">
    <x-ui.surface.header title="Modelos 3D" description="Arraste e solte para definir a ordem de exibição. As alterações são salvas ao clicar em 'Salvar ordenação'.">

        <x-slot:aside>
            <span id="aviso-ordenacao" class="hidden items-center gap-2 text-sm font-medium text-amber-700"
                role="status">
                <i class="fa-solid fa-circle-exclamation"></i>
                Alterações não salvas
            </span>
        </x-slot:aside>

    </x-ui-surface.header>
    <x-ui.surface.body>

        <form id="form-ordenacao" action="{{ route('modelos-3d.reorder', $animal_escolhido) }}" method="POST">
            @csrf
            @method('PATCH')
        </form>

        <x-ui.table title="Modelos 3D" subtitle="Gerencie os modelos anatômicos tridimensionais disponíveis." :count="$modelos->count()">
            <x-ui.table.head>
                <x-ui.table.row>
                    <x-ui.table.th :align="'center'">Ordem</x-ui.table.th>
                    <x-ui.table.th>Modelo</x-ui.table.th>
                    <x-ui.table.th>Arquivo</x-ui.table.th>
                    <x-ui.table.th>Status</x-ui.table.th>
                    <x-ui.table.th :align="'center'">Ações</x-ui.table.th>
                </x-ui.table.row>
            </x-ui.table.head>
            <x-ui.table.body id="modelos-sortable">
                @forelse ($modelos as $modelo)
                    <x-ui.table.row data-id="{{ $modelo->id }}">
                    <x-ui.table.td>
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                class="drag-handle cursor-grab text-slate-400 hover:text-emerald-700 active:cursor-grabbing"
                                title="Arrastar para reordenar"
                                aria-label="Reordenar {{ $modelo->titulo }}"
                            >
                                <i class="fa-solid fa-grip-vertical"></i>
                            </button>

                            <span class="numero-ordem text-sm font-medium tabular-nums text-slate-500">
                                {{ $modelo->ordem }}
                            </span>
                        </div>

                        <input type="hidden" name="modelos[]" value="{{ $modelo->id }}" form="form-ordenacao">
                    </x-ui.table.td>
                        <x-ui.table.td>
                            <div class="flex items-center gap-3">
                                @if ($modelo->preview_image_path)
                                    <img src="{{ asset('storage/' . $modelo->preview_image_path) }}" alt="{{ $modelo->titulo }}"
                                        class="h-16 w-16 shrink-0 rounded-lg object-cover">
                                @else
                                    <div
                                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                                        <i class="fa-solid fa-cube text-xl"></i>
                                    </div>
                                @endif
                                <div class="min-w-0 max-w-48">
                                    <p class="font-semibold text-slate-900">
                                        {{ $modelo->titulo }}
                                    </p>
                                    <p class="mt-1 truncate text-xs text-slate-500" title="{{ $modelo->slug }}">
                                        {{ $modelo->slug }}
                                    </p>
                                </div>
                            </div>
                        </x-ui.table.td>
                        <x-ui.table.td>
                            <div class="flex items-start gap-2">
                                <i class="fa-regular fa-file mt-1 text-lg text-slate-500"></i>

                                <div class="min-w-0">
                                    <p class="truncate text-sm text-slate-600" title="{{ basename($modelo->arquivo_path) }}">
                                        {{ basename($modelo->arquivo_path) }}
                                    </p>

                                    <p class="text-xs text-slate-400">
                                        {{ str_replace('.', ',', \Illuminate\Support\Number::fileSize(Storage::disk('public')->size($modelo->arquivo_path))) }}
                                    </p>
                                </div>
                            </div>
                        </x-ui.table.td>
                        <x-ui.table.td>
                            <span @class([
                                'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium',
                                'bg-emerald-50 text-emerald-700' => $modelo->ativo,
                                'bg-slate-100 text-slate-600' => !$modelo->ativo,
                            ])>
                                <span @class([
                                    'h-1.5 w-1.5 rounded-full',
                                    'bg-emerald-600' => $modelo->ativo,
                                    'bg-slate-400' => !$modelo->ativo,
                                ])></span>

                                {{ $modelo->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </x-ui.table.td>
                        <x-ui.table.td :align="'center'">
                            <div class="flex items-center justify-center gap-2">

                                {{-- Visualizar --}}
                                <a href="{{ route('modelos-3d.show', $modelo->slug) }}" rel="noopener noreferrer"
                                    title="Visualizar modelo" aria-label="Visualizar {{ $modelo->titulo }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                                    <i class="fa-regular fa-eye"></i>
                                </a>

                                {{-- Editar --}}
                                <a href="{{ route('modelos-3d.manage', ['animal' => $modelo->animal->slug, 'modelo' => $modelo->slug]) }}"
                                    title="Editar modelo" aria-label="Editar {{ $modelo->titulo }}"
                                    class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-emerald-50 hover:text-emerald-700">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                {{-- Excluir --}}
                                <x-ui.delete-button
                                    :action="route('modelos-3d.destroy', $modelo)"
                                    :name="$modelo->titulo"
                                    title="Excluir modelo 3D?"
                                    message="O modelo anatômico e seus arquivos associados serão removidos permanentemente."
                                    button-text="Excluir modelo"
                                />

                            </div>
                        </x-ui.table.td>
                    </x-ui.table.row>

                @empty
                    <x-ui.table.empty :colspan="5" title="Nenhum modelo 3D cadastrado"
                        description="Os modelos 3D cadastrados aparecerão aqui." icon="fa-solid fa-cube" />
                @endforelse
            </x-ui.table.body>
        </x-ui.table>

        @if ($modelos->count() > 1)
            <div class="mt-4 flex justify-end">
                <button
                    type="submit"
                    form="form-ordenacao"
                    class="rounded-lg bg-emerald-800 px-5 py-2.5 text-sm cursor-pointer font-semibold text-white transition hover:bg-emerald-900"
                >
                    <i class="fa-solid fa-floppy-disk mr-2"></i>
                    Salvar ordenação
                </button>
            </div>
        @endif

    </x-ui.surface.body>
</x-ui.surface>
<x-ui.confirm-delete />
