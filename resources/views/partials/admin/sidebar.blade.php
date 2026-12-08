<aside class="w-64 bg-white border-r border-slate-200 hidden md:flex md:flex-col">
    <div class="h-16 px-6 flex items-center border-b border-slate-200 font-bold text-lg text-slate-900">
        Geli Admin
    </div>
    <nav class="flex-1 p-4 space-y-1 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md bg-slate-100 font-medium text-slate-900">
            Dashboard
        </a>
        <a href="{{ route('public.home') }}" class="block px-3 py-2 rounded-md text-slate-600 hover:bg-slate-50">
            Ver sitio público
        </a>
    </nav>
</aside>