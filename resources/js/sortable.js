import Sortable from 'sortablejs';

const tabela = document.getElementById('modelos-sortable');

if (tabela) {
    const aviso = document.getElementById('aviso-ordenacao');
    const botaoSalvar = document.getElementById('btn-salvar-ordenacao');

    const obterOrdem = () =>
        Array.from(tabela.querySelectorAll('input[name="modelos[]"]'))
            .map(input => input.value);

    const ordemOriginal = obterOrdem();

    Sortable.create(tabela, {
        animation: 180,
        easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
        handle: '.drag-handle',

        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',

        forceFallback: false,
        swapThreshold: 0.65,
        preventOnFilter: false,

        onEnd() {
            tabela.querySelectorAll('tr').forEach((row, index) => {
                row.querySelector('.numero-ordem').textContent = index + 1;
            });

            const ordemAtual = obterOrdem();

            const alterado = ordemAtual.some(
                (id, index) => id !== ordemOriginal[index]
            );

            aviso?.classList.toggle('hidden', !alterado);
            aviso?.classList.toggle('flex', alterado);

            if (botaoSalvar) {
                botaoSalvar.disabled = !alterado;
            }
        },
    });
}
