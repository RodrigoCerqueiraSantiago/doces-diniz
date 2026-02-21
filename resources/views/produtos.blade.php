@extends('layouts.site')

@section('title', 'Produtos | Doces Diniz')

@section('content')
    <section class="relative overflow-hidden bg-azul-01 text-white">
        <div class="absolute inset-0 opacity-20"
             style="background-image: url('{{ asset('assets/img/banner-01.webp') }}'); background-size: cover; background-position: center;"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">Produtos</h1>
            <p class="mt-4 text-white/90 max-w-3xl text-base sm:text-lg leading-relaxed">
                Doce cristalizado é a nossa assinatura — mas a loja vai muito além: compotas, doces em barra, conservas, queijos,
                requeijão, geleias, biscoitos, cafés, mel, licores e outras delícias mineiras.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('contato') }}"
                   class="inline-flex items-center justify-center rounded-full bg-amarelo-02 text-azul-01 font-bold px-6 py-3 hover:bg-amarelo-03 transition">
                    Peça pelo WhatsApp / Tire dúvidas
                </a>
                <a href="{{ route('home') }}#visite"
                   class="inline-flex items-center justify-center rounded-full bg-white/10 text-white font-bold px-6 py-3 hover:bg-white/20 transition">
                    Ver endereço e horário
                </a>
            </div>
        </div>
    </section>

    @php
        $whats = 'https://api.whatsapp.com/send?phone=5535988388050&text=';
        $cats = [
            [
                'title' => 'Doces cristalizados (especialidade)',
                'desc' => 'Figo, laranja, mamão e outras frutas com sabor preservado.',
                'img' => 'assets/img/Doce Diniz-9343.webp',
                'msg' => 'Olá! Quero saber mais sobre os doces cristalizados (ex.: figo, laranja, mamão).',
            ],
            [
                'title' => 'Compotas e doces em calda',
                'desc' => 'Tradição mineira em potes e compotas para levar ou presentear.',
                'img' => 'assets/img/Doce Diniz-9356.webp',
                'msg' => 'Olá! Quero ver opções de compotas e doces em calda.',
            ],
            [
                'title' => 'Laticínios',
                'desc' => 'Queijos, requeijões e outras delícias fresquinhas.',
                'img' => 'assets/img/provolone temperado.webp',
                'msg' => 'Olá! Quero ver opções de queijos e laticínios.',
            ],
            [
                'title' => 'Geleias e biscoitos',
                'desc' => 'Combinações perfeitas para café da manhã ou lanche.',
                'img' => 'assets/img/unnamed (2).webp',
                'msg' => 'Olá! Quero ver opções de geleias e biscoitos.',
            ],
            [
                'title' => 'Conservas, pimentas e patês',
                'desc' => 'Sabores marcantes para acompanhar queijos e pratos.',
                'img' => 'assets/img/unnamed (4).webp',
                'msg' => 'Olá! Quero ver opções de conservas, pimentas e patês.',
            ],
            [
                'title' => 'Cafés e mel',
                'desc' => 'Clássicos mineiros que combinam com tudo.',
                'img' => 'assets/img/unnamed.webp',
                'msg' => 'Olá! Quero ver opções de cafés e mel.',
            ],
            [
                'title' => 'Licores e cachaças',
                'desc' => 'Para presentear ou celebrar com o sabor de Minas.',
                'img' => 'assets/img/unnamed (1).webp',
                'msg' => 'Olá! Quero ver opções de licores e cachaças.',
            ],
            [
                'title' => 'Diet (sem açúcar)',
                'desc' => 'Opções para quem quer reduzir açúcar sem abrir mão do sabor.',
                'img' => 'assets/img/unnamed (3).webp',
                'msg' => 'Olá! Quero ver as opções diet/sem açúcar.',
            ],
        ];
    @endphp

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach ($cats as $c)
                <article class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition border border-gray-100">
                    <div class="relative aspect-[16/10] bg-gray-100 overflow-hidden">
                        <img src="{{ asset($c['img']) }}"
                             alt="{{ $c['title'] }}"
                             class="h-full w-full object-cover group-hover:scale-[1.03] transition duration-500"
                             loading="lazy" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-5">
                            <h2 class="text-white text-lg sm:text-xl font-bold leading-tight">{{ $c['title'] }}</h2>
                            <p class="mt-1 text-white/90 text-sm leading-relaxed">{{ $c['desc'] }}</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <a href="{{ $whats . urlencode($c['msg']) }}" target="_blank"
                           class="inline-flex w-full items-center justify-center rounded-full bg-azul-03 text-white font-bold px-5 py-3 hover:bg-azul-02 transition">
                            Pedir pelo WhatsApp
                        </a>
                        <p class="mt-3 text-xs text-gray-500 leading-relaxed">
                            Dica: informe o que você procura (ex.: cristalizados, compotas, diet) para um atendimento mais rápido.
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection

