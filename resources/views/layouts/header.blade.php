<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4 flex items-center justify-between">
        <!-- Logo -->
        <a href="/" class="flex items-center px-0 py-0 bg-blue-400">
            <img src="{{ asset('assets/img/logo-02.png') }}" alt="Doces Diniz Logo" class="h-56 bg-red-300 px-0 py-0">
        </a>
        <!-- Navigation -->
        <nav class="hidden md:flex space-x-6">
            <a href="/" class="text-gray-800 hover:text-blue-600 font-medium">Home</a>
            <a href="/produtos" class="text-gray-800 hover:text-blue-600 font-medium">Produtos</a>
            <a href="/nossa-historia" class="text-gray-800 hover:text-blue-600 font-medium">Nossa História</a>
            <a href="/contato" class="text-gray-800 hover:text-blue-600 font-medium">Contato</a>
        </nav>
        <!-- WhatsApp Button -->
        <a href="https://api.whatsapp.com/send?phone=5535988388050" target="_blank"
           class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-full flex items-center">
            <i class="ri-whatsapp-fill mr-2"></i> Fale Conosco
        </a>
        <!-- Mobile Menu Toggle -->
        <button class="md:hidden text-gray-800 focus:outline-none">
            <i class="ri-menu-line text-2xl"></i>
        </button>
    </div>
</header>
