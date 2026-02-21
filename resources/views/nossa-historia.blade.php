@extends('layouts.site')

@section('title', 'Nossa História | Doces Diniz')

@section('content')
    <section class="bg-azul-01 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">Nossa História</h1>
            <p class="mt-4 text-white/90 max-w-3xl text-base sm:text-lg leading-relaxed">
                Desde <span class="font-bold text-amarelo-02">1982</span>, a Doces Diniz &amp; Laticínios leva o sabor artesanal de Minas Gerais
                para quem visita São Lourenço e para quem revende nossas delícias.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-5">
                <div class="rounded-2xl overflow-hidden shadow-lg bg-gray-100">
                    <img src="{{ asset('assets/img/23622099_1673789802696254_5291670122748857146_n.webp') }}"
                         alt="Doces Diniz & Laticínios em São Lourenço"
                         class="w-full h-auto object-cover" loading="lazy" />
                </div>
                <div class="mt-5 rounded-2xl border border-gray-200 bg-white p-5">
                    <h2 class="font-bold text-lg text-gray-900">O que faz a gente ser lembrado</h2>
                    <ul class="mt-3 space-y-2 text-gray-700 text-sm leading-relaxed">
                        <li><span class="font-semibold">Especialidade:</span> doces cristalizados feitos com cuidado para agradar os mais exigentes.</li>
                        <li><span class="font-semibold">Tradição:</span> mais de 40 anos de história em São Lourenço (Sul de Minas).</li>
                        <li><span class="font-semibold">Variedade:</span> do doce ao laticínio, do café ao licor — um mix completo.</li>
                        <li><span class="font-semibold">Atendimento:</span> foco em experiência na loja, com conforto e facilidade de estacionamento.</li>
                    </ul>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="space-y-6">
                    <div class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h2 class="text-xl sm:text-2xl font-bold text-brown-05">Uma tradição que vem da família</h2>
                        <p class="mt-3 text-gray-700 leading-relaxed">
                            A Doces Diniz nasceu do cuidado com a produção artesanal e da paixão por sabores genuínos.
                            Os mesmos princípios seguem até hoje: qualidade, carinho no preparo e atenção ao cliente.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-white p-6">
                        <h3 class="text-lg font-bold text-brown-05">Linha do tempo</h3>
                        <ol class="mt-4 space-y-4">
                            <li class="flex gap-3">
                                <div class="mt-1 h-2.5 w-2.5 rounded-full bg-amarelo-02 shrink-0"></div>
                                <div>
                                    <p class="font-semibold text-gray-900">1982</p>
                                    <p class="text-sm text-gray-700 leading-relaxed">Início do trabalho com doces e compotas, sempre priorizando padrão e qualidade.</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <div class="mt-1 h-2.5 w-2.5 rounded-full bg-amarelo-02 shrink-0"></div>
                                <div>
                                    <p class="font-semibold text-gray-900">Especialidade em cristalizados</p>
                                    <p class="text-sm text-gray-700 leading-relaxed">Figo, laranja, mamão e outras frutas com textura e sabor marcantes.</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <div class="mt-1 h-2.5 w-2.5 rounded-full bg-amarelo-02 shrink-0"></div>
                                <div>
                                    <p class="font-semibold text-gray-900">Nova loja e mais conforto</p>
                                    <p class="text-sm text-gray-700 leading-relaxed">Mais variedade de produtos, melhor experiência e mais facilidade para estacionar.</p>
                                </div>
                            </li>
                        </ol>
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-azul-01 text-white p-6">
                        <h3 class="text-lg font-bold">Quer conhecer de perto?</h3>
                        <p class="mt-2 text-white/90 text-sm leading-relaxed">
                            Estamos em São Lourenço-MG. Clique e fale com a equipe para saber de produtos, entregas e pagamentos.
                        </p>
                        <div class="mt-4 flex flex-col sm:flex-row gap-3">
                            <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
                               class="inline-flex items-center justify-center rounded-full bg-amarelo-02 text-azul-01 font-bold px-6 py-3 hover:bg-amarelo-03 transition">
                                Falar no WhatsApp
                            </a>
                            <a href="{{ route('contato') }}"
                               class="inline-flex items-center justify-center rounded-full bg-white/10 text-white font-bold px-6 py-3 hover:bg-white/20 transition">
                                Ver contato e localização
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

