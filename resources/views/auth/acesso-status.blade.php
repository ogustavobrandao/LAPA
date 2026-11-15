@extends('layouts.app')

@section('content')
<section class="mx-auto flex min-h-[75vh] max-w-4xl items-center justify-center px-6 py-12">

    <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-12">

        @if(Auth::user()->status == \App\Enums\StatusUser::Pendente)

            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                <i class="fa-regular fa-clock text-3xl"></i>
            </div>

            <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                Aguardando aprovação
            </span>

            <h1 class="mt-5 text-2xl font-bold tracking-tight text-slate-800">
                Seu acesso está em análise
            </h1>

            <p class="mt-4 text-sm leading-7 text-slate-600">
                Seu cadastro na plataforma LAPA foi realizado com sucesso.
                Para acessar as funcionalidades disponíveis aos usuários
                cadastrados, é necessário aguardar a autorização
                da equipe responsável.
            </p>

            <div class="mt-7 flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-left">
                <i class="fa-solid fa-circle-info mt-0.5 text-emerald-700"></i>

                <p class="text-sm leading-6 text-slate-600">
                    Assim que seu cadastro for aprovado, você poderá
                    acessar normalmente a plataforma com suas
                    credenciais atuais.
                </p>
            </div>

        @else

            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-red-600">
                <i class="fa-solid fa-circle-exclamation text-3xl"></i>
            </div>

            <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                Acesso não autorizado
            </span>

            <h1 class="mt-5 text-2xl font-bold tracking-tight text-slate-800">
                Não foi possível liberar seu acesso
            </h1>

            <p class="mt-4 text-sm leading-7 text-slate-600">
                Sua solicitação de acesso à plataforma LAPA
                não foi aprovada.
                Caso precise de mais informações, entre em
                contato com a equipe responsável.
            </p>

        @endif

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">

            <a
                href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800"
            >
                <i class="fa-solid fa-house text-xs"></i>
                Página inicial
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-lg cursor-pointer border border-slate-200 bg-white px-5 py-3 mo text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                >
                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                    Sair da conta
                </button>
            </form>

        </div>

    </div>

</section>
@endsection
