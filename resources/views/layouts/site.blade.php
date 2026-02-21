<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Doces Diniz & Laticínios — doces cristalizados, compotas, queijos e delícias mineiras em São Lourenço, MG, desde 1982.')">
    <meta name="keywords" content="@yield('meta_keywords', 'doces cristalizados, compotas, queijos, laticínios, São Lourenço, Minas Gerais, Doces Diniz')">
    <meta name="author" content="Doces Diniz">
    <meta name="robots" content="index,follow">
    <meta name="theme-color" content="#110d50">
    <link rel="canonical" href="{{ url()->current() }}">

    <title>@yield('title', 'Doces Diniz | São Lourenço - MG')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" href="{{ asset('assets/img/logo-02.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        body {
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
        }

        .mobile-menu {
            transform: translateY(-100%);
            transition: transform 0.3s ease-in-out;
        }
        .mobile-menu:not(.hidden) {
            transform: translateY(0);
        }
    </style>

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'Doces Diniz | São Lourenço - MG')">
    <meta property="og:description" content="@yield('og_description', 'Doces cristalizados, compotas, queijos e delícias mineiras. Desde 1982, em São Lourenço-MG.')">
    <meta property="og:image" content="{{ asset('assets/img/banner-01.webp') }}">

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "LocalBusiness",
            "name": "Doces Diniz & Laticínios",
            "image": "{{ asset('assets/img/banner-01.webp') }}",
            "url": "{{ url('/') }}",
            "telephone": "+55 35 3331-1865",
            "email": "docesdiniz@uol.com.br",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Rua Casimiro de Abreu, 30",
                "addressLocality": "São Lourenço",
                "addressRegion": "MG",
                "addressCountry": "BR"
            },
            "openingHoursSpecification": [
                { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday"], "opens": "07:30", "closes": "17:00" },
                { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Saturday"], "opens": "07:30", "closes": "13:00" }
            ],
            "sameAs": [
                "https://www.facebook.com/docesdinizelaticionios/"
            ]
        }
    </script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
    <a href="#conteudo" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:bg-white focus:text-gray-900 focus:px-4 focus:py-2 focus:rounded-lg focus:shadow">
        Pular para o conteúdo
    </a>
    <!-- Top Bar -->
    <section class="bg-blue-950 py-3 sm:py-4">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex space-x-3 sm:space-x-4">
                <a href="https://www.facebook.com/docesdinizelaticionios" target="_blank"
                   class="text-white hover:text-amarelo-02 transition duration-300" aria-label="Facebook da Doces Diniz">
                    <i class="ri-facebook-circle-fill text-xl sm:text-2xl"></i>
                </a>
                <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
                   class="text-white hover:text-amarelo-02 transition duration-300" aria-label="WhatsApp da Doces Diniz">
                    <i class="ri-whatsapp-fill text-xl sm:text-2xl"></i>
                </a>
            </div>
            <div class="flex flex-col sm:flex-row items-center gap-1 sm:gap-4 text-white/90 text-sm">
                <span class="inline-flex items-center gap-2">
                    <i class="ri-phone-fill"></i> (35) 3331-1865
                </span>
                <span class="hidden sm:inline text-white/40">•</span>
                <span class="inline-flex items-center gap-2">
                    <i class="ri-time-line"></i> Seg–Sex 07:30–17:00 | Sáb 07:30–13:00
                </span>
            </div>
        </div>
    </section>

    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ asset('assets/img/logo-02.png') }}" alt="Doces Diniz Logo" class="h-10 sm:h-12 w-auto" loading="eager">
            </a>
            <!-- Navigation -->
            <nav class="hidden md:flex space-x-4 lg:space-x-6">
                <a href="{{ route('home') }}" class="text-gray-800 hover:text-azul-03 font-medium text-sm lg:text-base transition duration-300">Home</a>
                <a href="{{ route('produtos') }}" class="text-gray-800 hover:text-azul-03 font-medium text-sm lg:text-base transition duration-300">Produtos</a>
                <a href="{{ route('nossa-historia') }}" class="text-gray-800 hover:text-azul-03 font-medium text-sm lg:text-base transition duration-300">Nossa História</a>
                <a href="{{ route('contato') }}" class="text-gray-800 hover:text-azul-03 font-medium text-sm lg:text-base transition duration-300">Contato</a>
            </nav>
            <!-- WhatsApp Button -->
            <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
               class="hidden sm:flex bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 sm:px-6 rounded-full items-center transition-all duration-300"
               style="background-color: #22c55e;" aria-label="Fale conosco pelo WhatsApp">
                <i class="ri-whatsapp-fill mr-2 text-lg"></i> Fale Conosco
            </a>
            <!-- Mobile Menu Toggle -->
            <button class="md:hidden text-gray-800 focus:outline-none focus:ring-2 focus:ring-azul-03" aria-label="Toggle menu" id="mobile-menu-toggle">
                <i class="ri-menu-line text-2xl"></i>
            </button>
        </div>
        <!-- Mobile Menu -->
        <div class="mobile-menu hidden md:hidden bg-white shadow-md" id="mobile-menu">
            <nav class="flex flex-col items-center py-4 space-y-4">
                <a href="{{ route('home') }}" class="text-gray-800 hover:text-azul-03 font-medium text-base transition duration-300">Home</a>
                <a href="{{ route('produtos') }}" class="text-gray-800 hover:text-azul-03 font-medium text-base transition duration-300">Produtos</a>
                <a href="{{ route('nossa-historia') }}" class="text-gray-800 hover:text-azul-03 font-medium text-base transition duration-300">Nossa História</a>
                <a href="{{ route('contato') }}" class="text-gray-800 hover:text-azul-03 font-medium text-base transition duration-300">Contato</a>
                <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
                   class="text-white bg-green-500 hover:bg-green-600 font-bold py-2 px-6 rounded-full transition-all duration-300"
                   style="background-color: #22c55e;">
                    <i class="ri-whatsapp-fill mr-2"></i> Fale pelo WhatsApp
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main id="conteudo">
        @yield('content')
    </main>

    <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
       class="fixed bottom-4 right-4 bg-green-600 text-white p-3 sm:p-4 rounded-full shadow-lg hover:bg-green-700 transition-all duration-300 z-50 focus:outline-none focus:ring-2 focus:ring-green-400"
       aria-label="Fale conosco pelo WhatsApp">
        <i class="ri-whatsapp-fill text-xl sm:text-2xl"></i>
    </a>

    <!-- Footer -->
    <footer class="bg-blue-950 text-white py-8 sm:py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8">
            <!-- About -->
            <div>
                <h3 class="text-lg sm:text-xl font-bold mb-4 text-amarelo-02">Doces Diniz & Laticínios</h3>
                <p class="text-gray-300 text-sm sm:text-base leading-relaxed">
                    Desde 1982, trazendo o sabor artesanal de Minas Gerais com doces cristalizados, compotas, queijos e muito mais.
                </p>
            </div>
            <!-- Contact -->
            <div>
                <h3 class="text-lg sm:text-xl font-bold mb-4 text-amarelo-02">Contato</h3>
                <p class="text-gray-300 text-sm sm:text-base">Rua Casimiro de Abreu, nº 30 — Porta do Céu, São Lourenço - MG</p>
                <p class="text-gray-300 text-sm sm:text-base">Telefone: (35) 3331-1865</p>
                <p class="text-gray-300 text-sm sm:text-base">WhatsApp: (35) 98838-8050</p>
                <p class="text-gray-300 text-sm sm:text-base">Email: docesdiniz@uol.com.br</p>
            </div>
            <!-- Social Media -->
            <div>
                <h3 class="text-lg sm:text-xl font-bold mb-4 text-amarelo-02">Siga-nos</h3>
                <div class="flex space-x-4">
                    <a href="https://www.facebook.com/docesdinizelaticionios" target="_blank"
                       class="text-gray-300 hover:text-amarelo-02 transition duration-300" aria-label="Facebook da Doces Diniz">
                        <i class="ri-facebook-circle-fill text-xl sm:text-2xl"></i>
                    </a>
                    <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
                       class="text-gray-300 hover:text-amarelo-02 transition duration-300" aria-label="WhatsApp da Doces Diniz">
                        <i class="ri-whatsapp-fill text-xl sm:text-2xl"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="mt-8 text-center text-gray-400 text-sm sm:text-base">
            &copy; {{ date('Y') }} Doces Diniz & Laticínios. Todos os direitos reservados.
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        const toggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        if (toggle && mobileMenu) {
            toggle.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                mobileMenu.classList.toggle('translate-y-0');
            });
        }
    </script>
</body>
</html>
