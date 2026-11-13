@props([
    'name',
    'accept' => null,
    'required' => false,
    'title' => 'Selecione um arquivo',
    'description' => 'Clique para escolher o arquivo',
    'hint' => null,
    'buttonText' => 'Selecionar arquivo',
    'icon' => 'fa-solid fa-arrow-up-from-bracket',
    'currentFile' => null,
    'previewUrl' => null,
])

<div
    x-data="{
        currentFile: @js($currentFile),
        fileName: null,
        preview: @js($previewUrl),
        objectUrl: null,

        updateFile(event) {
            const file = event.target.files[0];

            if (!file) return;

            this.fileName = file.name;

            if (this.objectUrl) {
                URL.revokeObjectURL(this.objectUrl);
                this.objectUrl = null;
            }

            if (file.type.startsWith('image/')) {
                this.objectUrl = URL.createObjectURL(file);
                this.preview = this.objectUrl;
            }
        }
    }"
    class="flex h-full flex-col"
>
    <label
        for="{{ $name }}"
        class="flex min-h-56 flex-1 cursor-pointer flex-col items-center
               justify-center rounded-xl border-2 border-dashed
               border-slate-200 bg-slate-50/40 px-4 py-5
               text-center transition-colors
               hover:border-emerald-400 hover:bg-emerald-50/30
               focus-within:border-emerald-500
               focus-within:ring-2 focus-within:ring-emerald-500/10"
    >
        <template x-if="preview">
            <img
                :src="preview"
                alt="Pré-visualização do arquivo"
                class="mb-3 h-20 w-28 rounded-lg object-cover"
            >
        </template>

        <template x-if="!preview">
            <i class="{{ $icon }} mb-3 text-xl text-emerald-700"></i>
        </template>

        <template x-if="fileName || currentFile">
            <div class="flex max-w-full flex-col items-center">
                <span
                    class="max-w-full truncate text-sm font-semibold text-slate-800"
                    x-text="fileName || currentFile"
                    :title="fileName || currentFile"
                ></span>

                <span
                    class="mt-1 text-xs text-slate-500"
                    x-text="fileName ? 'Novo arquivo selecionado' : 'Arquivo atual'"
                ></span>
            </div>
        </template>

        <template x-if="!fileName && !currentFile">
            <div class="flex flex-col items-center">
                <span class="text-sm font-semibold text-slate-800">
                    {{ $title }}
                </span>

                <span class="mt-1 text-xs text-slate-500">
                    {{ $description }}
                </span>
            </div>
        </template>

        <span
            class="mt-3 inline-flex items-center rounded-lg
                   border border-emerald-200 bg-white px-3 py-1.5
                   text-xs font-semibold text-emerald-800
                   transition-colors hover:bg-emerald-50"
            x-text="fileName || currentFile ? 'Substituir arquivo' : @js($buttonText)"
        ></span>

        <input
            type="file"
            id="{{ $name }}"
            name="{{ $name }}"
            @if ($accept) accept="{{ $accept }}" @endif
            @required($required)
            x-on:change="updateFile($event)"
            {{ $attributes->class(['sr-only']) }}
        >
    </label>

    @if ($hint)
        <p class="mt-2 text-xs text-slate-500">
            {{ $hint }}
        </p>
    @endif
</div>
