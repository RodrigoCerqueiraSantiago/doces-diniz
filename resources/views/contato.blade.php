@extends('layouts.site')

@section('title', 'Contato | Doces Diniz')

@section('content')
    <section class="bg-azul-01 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">Contato</h1>
            <p class="mt-4 text-white/90 max-w-3xl text-base sm:text-lg leading-relaxed">
                Fale com a Doces Diniz &amp; Laticínios para saber sobre produtos, disponibilidade, entregas e pagamentos.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="text-xl font-bold text-brown-05">Informações</h2>
                    <div class="mt-4 space-y-2 text-gray-700 leading-relaxed">
                        <p><span class="font-semibold">Endereço:</span> Rua Casimiro de Abreu, nº 30 — Porta do Céu, São Lourenço - MG</p>
                        <p><span class="font-semibold">Telefone:</span> (35) 3331-1865</p>
                        <p><span class="font-semibold">WhatsApp:</span> (35) 98838-8050</p>
                        <p><span class="font-semibold">E-mail:</span> docesdiniz@uol.com.br</p>
                        <p class="pt-2"><span class="font-semibold">Horário:</span></p>
                        <p class="text-sm">Segunda a sexta: 07:30 às 17:00</p>
                        <p class="text-sm">Sábado: 07:30 às 13:00</p>
                        <p class="text-sm">Domingo: fechado</p>
                    </div>

                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                        <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
                           class="inline-flex flex-1 items-center justify-center rounded-full bg-green-600 text-white font-bold px-6 py-3 hover:bg-green-700 transition">
                            Falar no WhatsApp
                        </a>
                        <a href="tel:+553533311865"
                           class="inline-flex flex-1 items-center justify-center rounded-full bg-azul-03 text-white font-bold px-6 py-3 hover:bg-azul-02 transition">
                            Ligar agora
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl overflow-hidden shadow-md border border-gray-200 bg-gray-100 h-72 sm:h-80">
                    <iframe
                        title="Mapa - Doces Diniz & Laticínios"
                        src="https://www.google.com/maps?q=Rua%20Casimiro%20de%20Abreu%2030%20S%C3%A3o%20Louren%C3%A7o%20MG&output=embed"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-brown-05">Envie uma mensagem</h2>
                    <p class="mt-2 text-gray-600 text-sm leading-relaxed">
                        Preencha os dados abaixo e envie sua mensagem. Nossa equipe retorna o mais rápido possível.
                    </p>

                    @if (session('success'))
                        <div class="mt-5 rounded-xl border border-green-200 bg-green-50 text-green-800 px-4 py-3 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contato.enviar') }}" method="POST" class="mt-6 space-y-4">
                        @csrf

                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700">Nome</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                   class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-azul-03 focus:ring focus:ring-azul-03/20"
                                   placeholder="Seu nome" />
                            @error('name')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700">E-mail</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                   class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-azul-03 focus:ring focus:ring-azul-03/20"
                                   placeholder="seuemail@exemplo.com" />
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700">Mensagem</label>
                            <textarea id="message" name="message" rows="5" required
                                      class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-azul-03 focus:ring focus:ring-azul-03/20"
                                      placeholder="Conte o que você procura (ex.: cristalizados, compotas, diet, queijos) e se é para consumo ou revenda.">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row gap-3">
                            <button type="submit"
                                    class="inline-flex flex-1 items-center justify-center rounded-full bg-azul-03 text-white font-bold px-6 py-3 hover:bg-azul-02 transition">
                                Enviar mensagem
                            </button>
                            <a href="{{ route('produtos') }}"
                               class="inline-flex flex-1 items-center justify-center rounded-full bg-gray-100 text-gray-900 font-bold px-6 py-3 hover:bg-gray-200 transition">
                                Ver produtos
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

