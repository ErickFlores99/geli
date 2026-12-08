<header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
    <span class="text-sm font-medium text-slate-600">Administración</span>

    <div class="flex items-center gap-4">
        <span class="text-sm text-slate-500">{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900 transition"
            >
                Cerrar sesión
            </button>
        </form>
    </div>
</header>