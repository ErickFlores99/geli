<header class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('public.home') }}" class="font-bold text-lg text-gray-900">
            Geli
        </a>
        <nav class="flex items-center gap-4 text-sm">
            <a href="{{ route('public.home') }}" class="text-gray-600 hover:text-gray-900">Inicio</a>
            <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-md bg-gray-900 text-white hover:bg-gray-800">
                Panel Admin
            </a>
        </nav>
    </div>
</header>