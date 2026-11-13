<div x-data="{
    open: false,
    submitting: false,
    action: '',
    title: '',
    name: '',
    message: '',
    buttonText: 'Excluir',

    openModal(data) {
        if (this.open || !data?.action) return;

        this.action = data.action;
        this.title = data.title ?? 'Confirmar exclusão';
        this.name = data.name ?? '';
        this.message = data.message ?? 'Tem certeza de que deseja excluir este registro?';
        this.buttonText = data.buttonText ?? 'Excluir';
        this.submitting = false;
        this.open = true;
    },

    closeModal() {
        if (this.submitting) return;

        this.open = false;
    },

    submitForm(event) {
        if (this.submitting) {
            event.preventDefault();
            return;
        }

        this.submitting = true;
    }
}" x-on:confirm-delete.window="openModal($event.detail)">
    <template x-teleport="body">
        <div x-show="open" x-cloak x-trap.inert.noscroll="open"
            x-on:keydown.escape.window="
                if (open && !submitting) {
                    $event.preventDefault();
                    closeModal();
                }
            "
            x-on:click.self="closeModal()"
            class="fixed inset-0 z-50 flex items-center justify-center
                   bg-slate-950/50 p-4 backdrop-blur-[2px]">
            <div role="alertdialog" aria-modal="true" aria-labelledby="confirm-delete-title"
                aria-describedby="confirm-delete-message" x-on:click.stop
                class="w-full max-w-md overflow-hidden rounded-2xl
                       bg-white shadow-2xl">
                {{-- Cabeçalho --}}
                <div class="bg-red-600 px-5 py-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center
                                       justify-center rounded-lg bg-white/15
                                       text-white"
                                aria-hidden="true">
                                <i class="fa-regular fa-trash-can text-sm"></i>
                            </div>

                            <div class="min-w-0">
                                <h2 id="confirm-delete-title" class="text-base font-semibold text-white" x-text="title">
                                </h2>

                                <p class="mt-0.5 text-xs text-red-100">
                                    Confirme a exclusão do registro.
                                </p>
                            </div>
                        </div>

                        <button type="button" x-on:click="closeModal()" x-bind:disabled="submitting"
                            class="flex h-8 w-8 shrink-0 cursor-pointer
                                   items-center justify-center rounded-md
                                   text-white/80 transition-colors
                                   hover:bg-white/10 hover:text-white
                                   focus-visible:outline-2
                                   focus-visible:outline-offset-2
                                   focus-visible:outline-white
                                   disabled:cursor-not-allowed
                                   disabled:opacity-50"
                            aria-label="Fechar confirmação">
                            <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                {{-- Conteúdo --}}
               <div class="px-6 pt-6 pb-5">
                    <p class="text-sm font-medium text-slate-700">
                        Tem certeza de que deseja excluir
                        <span x-show="name" x-cloak>
                            <strong
                                class="font-semibold text-slate-900"
                                x-text="name"
                            ></strong>
                        </span>
                        <span x-show="!name" x-cloak>este registro</span>?
                    </p>

                    <div
                        id="confirm-delete-message"
                        class="mt-3 flex items-start gap-2.5"
                    >
                        <i
                            class="fa-solid fa-circle-exclamation
                                   mt-0.5 text-xs text-[#f70814]"
                            aria-hidden="true"
                        ></i>

                        <p
                            class="text-sm leading-relaxed text-slate-500"
                            x-text="message"
                        ></p>
                    </div>
                </div>

                {{-- Rodapé e formulário --}}
                <form method="POST" x-bind:action="action" x-on:submit="submitForm($event)">
                    @csrf
                    @method('DELETE')

                    <div
                        class="flex items-center justify-end gap-2.5
                               border-t border-slate-100 px-5 py-3.5">
                        <button type="button" x-on:click="closeModal()" x-bind:disabled="submitting"
                            class="cursor-pointer rounded-lg
                                   border border-slate-200 bg-white
                                   px-3.5 py-2 text-xs font-semibold
                                   text-slate-700 transition-colors
                                   hover:bg-slate-50
                                   focus-visible:outline-2
                                   focus-visible:outline-offset-2
                                   focus-visible:outline-emerald-600
                                   disabled:cursor-not-allowed
                                   disabled:opacity-50">
                            Cancelar
                        </button>

                        <button type="submit" x-bind:disabled="submitting"
                            class="inline-flex cursor-pointer items-center
                                   justify-center gap-2 rounded-lg
                                   bg-red-600 px-3.5 py-2 text-xs
                                   font-semibold text-white
                                   transition-colors hover:bg-red-700
                                   focus-visible:outline-2
                                   focus-visible:outline-offset-2
                                   focus-visible:outline-red-600
                                   disabled:cursor-not-allowed
                                   disabled:opacity-60">
                            <i class="fa-solid text-xs"
                                :class="submitting
                                    ?
                                    'fa-spinner fa-spin' :
                                    'fa-trash-can'"
                                aria-hidden="true"></i>

                            <span x-text="submitting ? 'Excluindo...' : buttonText"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
