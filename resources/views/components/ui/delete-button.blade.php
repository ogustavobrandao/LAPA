@props([
    'action',
    'name' => null,
    'title' => 'Confirmar exclusão',
    'message' => null,
    'buttonText' => 'Excluir',
])

@php
    $message ??= $name
        ? "Tem certeza de que deseja excluir {$name}? Esta ação não poderá ser desfeita."
        : 'Tem certeza de que deseja excluir este registro? Esta ação não poderá ser desfeita.';

    $data = [
        'action' => $action,
        'title' => $title,
        'name' => $name,
        'message' => $message,
        'buttonText' => $buttonText,
    ];
@endphp

<button
    type="button"
    x-data="{}"
    data-confirm="{{ json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) }}"
    x-on:click="$dispatch('confirm-delete', JSON.parse($el.dataset.confirm))"
    {{ $attributes->class([
        'flex h-9 w-9 cursor-pointer items-center justify-center
         rounded-lg border border-red-100 text-red-600
         transition-colors hover:bg-red-50
         focus-visible:outline-2 focus-visible:outline-offset-2
         focus-visible:outline-red-600'
    ]) }}
    aria-label="{{ $name ? 'Excluir ' . $name : 'Excluir registro' }}"
    title="Excluir"
>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @else
        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
    @endif
</button>
