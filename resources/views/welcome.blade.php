@extends('layouts.app')

@section('content')
    <section class="relative overflow-hidden lg:pt-5 lg:pb-16 2xl:pt-10 2xl:pb-36">
        <main class="mx-auto max-w-360 px-6 py-12 lg:px-8 lg:py-0">
            <div class="grid items-center gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="max-w-2xl">
                    <span
                        class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-800">
                        Plataforma LAPA
                    </span>

                    <h1
                        class="mt-4 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                        Laboratório de Anatomia e Patologia Animal
                    </h1>

                    <p class="mt-5 text-lg leading-8 text-slate-600">
                        Um ambiente digital dedicado ao ensino e à aprendizagem da anatomia animal,
                        reunindo conteúdos interativos e recursos tridimensionais para ampliar as possibilidades de estudo.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('atlas.index') }}"
                            class="inline-flex items-center justify-center gap-3
                                   rounded-2xl bg-emerald-700 px-6 py-3.5
                                   text-sm font-semibold text-white shadow-lg
                                   transition hover:bg-emerald-800
                                   focus-visible:outline-2 focus-visible:outline-offset-2
                                   focus-visible:outline-emerald-700">
                            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
                            Explorar atlas
                        </a>

                        <a href="{{ route('modelos-3d.index') }}"
                            class="inline-flex items-center justify-center gap-3
                                   rounded-2xl border border-slate-300 bg-white
                                   px-6 py-3.5 text-sm font-semibold text-slate-700
                                   transition hover:border-emerald-600
                                   hover:bg-emerald-50 hover:text-emerald-800
                                   focus-visible:outline-2 focus-visible:outline-offset-2
                                   focus-visible:outline-emerald-700">
                            <i class="fa-solid fa-cube" aria-hidden="true"></i>
                            Explorar modelos 3D
                        </a>
                    </div>
                </div>

                <div class="flex justify-center lg:justify-end">
                    <div class="rounded-4xl border border-slate-200 bg-white p-4 shadow-xl">
                        <img src="{{ asset('img/hero-direita-lapa-1024.webp') }}"
                            srcset="
                                {{ asset('img/hero-direita-lapa-640.webp') }} 640w,
                                {{ asset('img/hero-direita-lapa-1024.webp') }} 1024w,
                                {{ asset('img/hero-direita-lapa-1440.webp') }} 1440w,
                                {{ asset('img/hero-direita-lapa-1920.webp') }} 1920w
                            "
                            alt="Ilustração do LAPA" class="w-full max-w-lg rounded-3xl" loading="eager"
                            fetchpriority="high" decoding="async">
                    </div>
                </div>
            </div>
        </main>
    </section>
@endsection
