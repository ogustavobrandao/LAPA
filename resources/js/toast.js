
import Toastify from 'toastify-js';
import 'toastify-js/src/toastify.css';

const variants = {
    success: {
        title: 'Sucesso',
        icon: 'fa-circle-check',
        iconClass: 'bg-emerald-50 text-emerald-600',
        progressClass: 'bg-emerald-500',
        duration: 4000,
    },
    error: {
        title: 'Erro',
        icon: 'fa-circle-xmark',
        iconClass: 'bg-red-50 text-red-600',
        progressClass: 'bg-red-500',
        duration: 6000``,
    },
    warning: {
        title: 'Atenção',
        icon: 'fa-triangle-exclamation',
        iconClass: 'bg-amber-50 text-amber-600',
        progressClass: 'bg-amber-500',
        duration: 6000,
    },
    info: {
        title: 'Informação',
        icon: 'fa-circle-info',
        iconClass: 'bg-sky-50 text-sky-600',
        progressClass: 'bg-sky-500',
        duration: 4000,
    },
};

function show(message, type = 'info', options = {}) {
    const variant = variants[type] ?? variants.info;
    const duration = options.duration ?? variant.duration;

    const element = document.createElement('div');

    element.className = `
        w-[420px] max-w-[calc(100vw-2rem)]
        overflow-hidden rounded-xl border
        border-slate-200 bg-white shadow-lg
    `;

    element.innerHTML = `
        <div class="flex items-center gap-3 p-4">

            <div class="
                flex size-10 shrink-0 items-center
                justify-center rounded-lg
                ${variant.iconClass}
            ">
                <i
                    class="fa-solid ${variant.icon} text-lg"
                    aria-hidden="true"
                ></i>
            </div>

            <div class="min-w-0 flex-1">
                <p
                    data-title
                    class="text-sm font-semibold text-slate-800"
                ></p>

                <p
                    data-message
                    class="mt-0.5 wrap-break-word text-sm text-slate-600"
                ></p>
            </div>

            <button
                type="button"
                data-close
                aria-label="Fechar notificação"
                class="
                    self-start shrink-0 cursor-pointer
                    rounded-md p-1 text-slate-400
                    transition-colors
                    hover:bg-slate-100 hover:text-slate-700
                    focus-visible:outline-2
                    focus-visible:outline-slate-500
                "
            >
                <i
                    class="fa-solid fa-xmark"
                    aria-hidden="true"
                ></i>
            </button>

        </div>

        ${duration > 0 ? `
            <div class="h-1 w-full bg-slate-100">
                <div
                    data-progress
                    aria-hidden="true"
                    class="
                        h-full w-full origin-left
                        ${variant.progressClass}
                    "
                ></div>
            </div>
        ` : ''}
    `;

    element.querySelector('[data-title]').textContent =
        options.title ?? variant.title;

    element.querySelector('[data-message]').textContent =
        message;

    const instance = Toastify({
        node: element,
        gravity: 'top',
        position: 'center',
        duration: -1,
        close: false,
        stopOnFocus: false,

        ariaLive: type === 'error' ? 'assertive' : 'polite',

        className: `
            fixed!
            left-1/2!
            right-auto!
            translate-none!
            transform-[translateX(-50%)]!
            mx-0!
            mt-20!
            mb-0!
            p-0!
            w-max!
            max-w-[calc(100vw-2rem)]!
            bg-none!
            bg-transparent!
            shadow-none!
            z-[9999]!
        `.trim().replace(/\s+/g, ' '),
        });

    let animation;
    let closed = false;

    function close() {
        if (closed) {
            return;
        }

        closed = true;

        animation?.cancel();

        instance.hideToast();
    }

    element
        .querySelector('[data-close]')
        .addEventListener('click', close);

    instance.showToast();

    const progress = element.querySelector('[data-progress]');

    if (progress) {
        animation = progress.animate(
            [
                { transform: 'scaleX(1)' },
                { transform: 'scaleX(0)' },
            ],
            {
                duration,
                easing: 'linear',
                fill: 'forwards',
            }
        );

        animation.onfinish = close;

        element.addEventListener('mouseenter', () => {
            animation.pause();
        });

        element.addEventListener('mouseleave', () => {
            if (!element.matches(':focus-within')) {
                animation.play();
            }
        });

        element.addEventListener('focusin', () => {
            animation.pause();
        });

        element.addEventListener('focusout', event => {
            if (
                !element.contains(event.relatedTarget) &&
                !element.matches(':hover')
            ) {
                animation.play();
            }
        });
    }

    return instance;
}

export const toast = {
    success: (message, options) => show(message, 'success', options),
    error: (message, options) => show(message, 'error', options),
    warning: (message, options) => show(message, 'warning', options),
    info: (message, options) => show(message, 'info', options),
};
