@extends('layouts.site')

@section('content')
    @php
        $whats = 'https://api.whatsapp.com/send?phone=5535988388050&text=';
    @endphp
    {{-- Seção do Banner Principal --}}
    <section class="relative h-[300px] sm:h-[400px] md:h-[500px] lg:h-[600px] bg-cover bg-center bg-no-repeat"
             style="background-image: url('{{ asset('assets/img/banner-01.webp') }}');">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/30"></div>
        <div class="relative container mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-center text-center text-white">
            <div class="animate-fade-in">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-4 drop-shadow-lg tracking-tight">
                    O Verdadeiro Sabor de Minas
                </h1>
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl mb-8 drop-shadow-lg max-w-3xl mx-auto leading-relaxed">
                    Doces cristalizados, compotas, queijos e laticínios artesanais feitos com amor em São Lourenço, MG.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4 sm:gap-6">
                    <a href="{{ route('produtos') }}"
                       class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 sm:py-3 px-6 sm:px-8 rounded-full transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       style="background-color: #2563eb;">
                        Explore Nossos Produtos
                    </a>
                    <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
                       class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 sm:py-3 px-6 sm:px-8 rounded-full transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-400"
                       style="background-color: #22c55e;">
                        Fale pelo WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Seção de Cards (Destaques) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-gray-800 mb-8 sm:mb-12" style="color: #534138;">
            Nossa Qualidade e Tradição em Cada Doce
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            <!-- Card 1: Doce de Figo em Calda -->
            <div class="relative rounded-xl shadow-lg overflow-hidden h-64 sm:h-72 text-center group transition-transform duration-300 hover:-translate-y-2 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-500">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                     style="background-image: url('{{ asset('assets/img/Doce Diniz-9343.webp') }}');"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-60 transition-opacity duration-300"></div>
                <div class="relative z-10 p-4 sm:p-6 text-white w-full">
                    <h3 class="text-lg sm:text-xl font-bold mb-1">Doce de Figo em Calda</h3>
                    <p class="text-xs sm:text-sm font-light">Feito com figos frescos, cristalizados com perfeição.</p>
                </div>
            </div>
            <!-- Card 2: Laticínios -->
            <div class="relative rounded-xl shadow-lg overflow-hidden h-64 sm:h-72 text-center group transition-transform duration-300 hover:-translate-y-2 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-500">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                     style="background-image: url('{{ asset('assets/img/provolone temperado.webp') }}');"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-60 transition-opacity duration-300"></div>
                <div class="relative z-10 p-4 sm:p-6 text-white w-full">
                    <h3 class="text-lg sm:text-xl font-bold mb-1">Laticínios Fresquinhos</h3>
                    <p class="text-xs sm:text-sm font-light">Queijos artesanais, requeijões e manteigas de Minas.</p>
                </div>
            </div>
            <!-- Card 3: Variedade de Doces -->
            <div class="relative rounded-xl shadow-lg overflow-hidden h-64 sm:h-72 text-center group transition-transform duration-300 hover:-translate-y-2 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-500">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                     style="background-image: url('{{ asset('assets/img/Doce Diniz-9356.webp') }}');"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-60 transition-opacity duration-300"></div>
                <div class="relative z-10 p-4 sm:p-6 text-white w-full">
                    <h3 class="text-lg sm:text-xl font-bold mb-1">Um Mundo de Delícias</h3>
                    <p class="text-xs sm:text-sm font-light">Compotas, geleias e doces cristalizados para todos os gostos.</p>
                </div>
            </div>
            <!-- Card 4: Diet Products -->
            <div class="relative rounded-xl shadow-lg overflow-hidden h-64 sm:h-72 text-center group transition-transform duration-300 hover:-translate-y-2 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-500">
                <div class="absolute inset-0 bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                     style="background-image: url('{{ asset('assets/img/unnamed (3).webp') }}');"></div>
                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-60 transition-opacity duration-300"></div>
                <div class="relative z-10 p-4 sm:p-6 text-white w-full">
                    <h3 class="text-lg sm:text-xl font-bold mb-1">Doces Diet</h3>
                    <p class="text-xs sm:text-sm font-light">Delícias sem açúcar para quem busca sabor e saúde.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Seção de Destaques (CTA rápido) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="flex items-end justify-between gap-4 flex-col sm:flex-row">
            <div>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-800" style="color: #534138;">
                    Peça com praticidade
                </h2>
                <p class="mt-2 text-gray-600 max-w-2xl">
                    Escolha o que você procura e envie o pedido direto pelo WhatsApp com a mensagem pronta.
                </p>
            </div>
            <a href="{{ route('produtos') }}"
               class="inline-flex items-center justify-center bg-azul-03 hover:bg-azul-02 text-white font-bold py-3 px-7 rounded-full transition">
                Ver vitrine completa
            </a>
        </div>

        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            @php
                $destaques = [
                    ['nome' => 'Doces cristalizados', 'img' => 'assets/img/Doce Diniz-9343.webp', 'msg' => 'Olá! Quero ver opções de doces cristalizados (figo, laranja, mamão).'],
                    ['nome' => 'Compotas', 'img' => 'assets/img/Doce Diniz-9356.webp', 'msg' => 'Olá! Quero ver opções de compotas e doces em calda.'],
                    ['nome' => 'Laticínios', 'img' => 'assets/img/provolone temperado.webp', 'msg' => 'Olá! Quero ver opções de queijos e laticínios.'],
                    ['nome' => 'Diet (sem açúcar)', 'img' => 'assets/img/unnamed (3).webp', 'msg' => 'Olá! Quero ver as opções diet/sem açúcar.'],
                ];
            @endphp

            @foreach ($destaques as $p)
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition border border-gray-100">
                    <img src="{{ asset($p['img']) }}" alt="{{ $p['nome'] }}"
                         class="w-full h-44 object-cover" loading="lazy">
                    <div class="p-5 text-center">
                        <h3 class="text-lg font-semibold mb-3">{{ $p['nome'] }}</h3>
                        <a href="{{ $whats . urlencode($p['msg']) }}" target="_blank"
                           class="inline-flex w-full items-center justify-center bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-full transition">
                            Pedir no WhatsApp
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Seção de Qualidade Garantida --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 bg-gray-50">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-gray-800 mb-8 sm:mb-12" style="color: #534138;">
            Qualidade Garantida
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 text-center animate-fade-in-up">
                <p class="text-gray-600 italic text-sm sm:text-base mb-4">"Os doces cristalizados da Doces Diniz são simplesmente incríveis! O sabor da fruta é preservado em cada mordida."</p>
                <p class="text-gray-800 font-semibold text-sm sm:text-base">Maria S., Cliente</p>
            </div>
            <!-- Testimonial 2 -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 text-center animate-fade-in-up animation-delay-200">
                <p class="text-gray-600 italic text-sm sm:text-base mb-4">"A qualidade dos queijos e o atendimento na loja são impecáveis. Sempre volto!"</p>
                <p class="text-gray-800 font-semibold text-sm sm:text-base">João P., Cliente</p>
            </div>
            <!-- Quality Guarantee -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 text-center animate-fade-in-up animation-delay-400">
                <p class="text-gray-600 italic text-sm sm:text-base mb-4">Desde 1982, seguimos rigorosos padrões de qualidade para levar o melhor de Minas Gerais até você.</p>
                <p class="text-gray-800 font-semibold text-sm sm:text-base">Doces Diniz</p>
            </div>
        </div>
    </section>

    {{-- Seção de História da Empresa --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="flex flex-col md:flex-row items-center gap-6 sm:gap-12">
            <div class="md:w-1/2 order-2 md:order-1">
                <img src="{{ asset('assets/img/WhatsApp Image 2025-09-08 at 19.05.29.jpeg') }}" alt="Doces Diniz em São Lourenço"
                     class="rounded-xl shadow-2xl w-full h-auto object-cover" loading="lazy">
            </div>
            <div class="md:w-1/2 text-center md:text-left order-1 md:order-2 animate-fade-in-right">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-6 text-gray-800" style="color: #534138;">
                    Uma Tradição que Vem da Família
                </h2>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-6">
                    Desde 1982, a família Diniz se dedica à produção de doces e laticínios com a tradição e o sabor
                    inconfundível de Minas Gerais. Localizada na charmosa São Lourenço, nossa loja é um reflexo do amor e do
                    cuidado que temos em cada produto.
                </p>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-6">
                    Nossos doces são feitos com o carinho e cuidado de quem entende de sabor, atendendo aos mais altos
                    padrões de qualidade. É o gosto da infância, da fazenda, com a garantia e profissionalismo que você
                    merece.
                </p>
                <a href="{{ route('nossa-historia') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 sm:py-3 px-6 sm:px-8 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   style="background-color: #2563eb;">
                    Conheça Nossa História
                </a>
            </div>
        </div>
    </section>

    {{-- Seção de Contato e Endereço --}}
    <section class="bg-gray-100 py-12 sm:py-16" id="visite">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-4 sm:mb-6 text-gray-800" style="color: #534138;">
                Venha nos Visitar!
            </h2>
            <div class="bg-white rounded-xl shadow-lg p-6 sm:p-8">
                <p class="text-base sm:text-lg md:text-xl text-gray-800 font-semibold mb-2 sm:mb-4">
                    Encontre Nossa Loja em São Lourenço, MG
                </p>
                <p class="text-sm sm:text-md md:text-lg text-gray-700 leading-relaxed mb-4">
                    Rua Casimiro de Abreu, nº 30 — Porta do Céu, São Lourenço - MG
                </p>
                <p class="text-sm sm:text-md md:text-lg text-gray-700 leading-relaxed mb-4">
                    <i class="ri-phone-fill mr-2 text-blue-600" style="color: #2563eb;"></i> (35) 3331-1865 |
                    <i class="ri-whatsapp-fill mr-2 text-green-500" style="color: #22c55e;"></i> (35) 98838-8050
                </p>
                <p class="text-sm sm:text-md md:text-lg text-gray-700 leading-relaxed mb-6">
                    <i class="ri-mail-fill mr-2 text-blue-600" style="color: #2563eb;"></i> docesdiniz@uol.com.br
                </p>
                <div class="mb-6 sm:mb-8">
                    <p class="text-sm sm:text-md font-semibold text-gray-800">Horário de Funcionamento</p>
                    <p class="text-sm sm:text-md text-gray-700">Segunda a Sexta: 07:30 às 17:00</p>
                    <p class="text-sm sm:text-md text-gray-700">Sábado: 07:30 às 13:00</p>
                    <p class="text-sm sm:text-md text-gray-700">Domingo: Fechado</p>
                </div>
                <div class="w-full h-64 sm:h-80 rounded-xl overflow-hidden mb-6 sm:mb-8">
                    <iframe
                        src="https://www.google.com/maps?q=Rua%20Casimiro%20de%20Abreu%2030%20S%C3%A3o%20Louren%C3%A7o%20MG&output=embed"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <a href="{{ route('contato') }}"
                   class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 sm:py-3 px-6 sm:px-8 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                   style="background-color: #2563eb;">
                    Envie sua Mensagem
                </a>
            </div>
        </div>
    </section>

    {{-- Seção de Formulário de Contato --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-center text-gray-800 mb-8 sm:mb-12" style="color: #534138;">
            Entre em Contato
        </h2>
        @if (session('success'))
            <div class="max-w-lg mx-auto mb-6 rounded-xl border border-green-200 bg-green-50 text-green-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif
        <form action="{{ route('contato.enviar') }}" method="POST" class="max-w-lg mx-auto space-y-4 sm:space-y-6">
            @csrf
            <div>
                <label for="name" class="block text-sm sm:text-base font-medium text-gray-700">Nome</label>
                <input type="text" id="name" name="name" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"
                       placeholder="Seu nome">
            </div>
            <div>
                <label for="email" class="block text-sm sm:text-base font-medium text-gray-700">E-mail</label>
                <input type="email" id="email" name="email" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"
                       placeholder="Seu e-mail">
            </div>
            <div>
                <label for="message" class="block text-sm sm:text-base font-medium text-gray-700">Mensagem</label>
                <textarea id="message" name="message" rows="4" required
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-500 focus:ring-opacity-50"
                          placeholder="Sua mensagem"></textarea>
            </div>
            <div class="text-center">
                <button type="submit"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 sm:py-3 px-6 sm:px-8 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        style="background-color: #2563eb;">
                    Enviar Mensagem
                </button>
            </div>
        </form>
    </section>

@endsection

