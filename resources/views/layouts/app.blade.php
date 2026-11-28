<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Control') — Marcelo G. Chuchuy | Cartera de Seguros</title>
    <link rel="icon" href="{{ asset('images/logo-mgc.jpeg') }}" type="image/jpeg">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

    {{-- Sidebar Desktop --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-mgc-navy text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out shadow-xl">
        <div class="p-5 border-b border-white/10 flex items-center gap-3">
            <img src="{{ asset('images/logo-mgc.jpeg') }}" alt="Logo MGC" class="w-12 h-12 rounded-full object-cover ring-2 ring-mgc-gold shadow-md bg-white shrink-0">
            <div class="min-w-0">
                <div class="font-bold text-sm tracking-tight text-white truncate">Marcelo G. Chuchuy</div>
                <div class="text-[11px] font-medium text-mgc-gold-light truncate">Asesor Productor de Seguros</div>
                <div class="text-[10px] text-slate-400">M.P. 102155</div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @php
                $navItem = fn(string $route, string $label, string $icon, ?string $badge = null, string $badgeClass = 'bg-mgc-gold text-mgc-navy') => [
                    'route' => $route,
                    'label' => $label,
                    'icon' => $icon,
                    'badge' => $badge,
                    'badgeClass' => $badgeClass,
                    'active' => request()->routeIs($route . '*') || (request()->routeIs('dashboard') && $route === 'dashboard'),
                ];
                $items = [
                    $navItem('dashboard', 'Panel de Control', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'),
                    $navItem('polizas.index', 'Pólizas', 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'),
                    $navItem('clientes.index', 'Clientes', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'),
                    $navItem('vendedores.index', 'Vendedores', 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'),
                    $navItem('auditoria.index', 'Auditoría de Datos', 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'),
                    $navItem('recordatorios.index', 'Recordatorios', 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'Etapa 2', 'bg-mgc-gold/20 text-mgc-gold-light border border-mgc-gold/40'),
                ];
            @endphp

            @foreach ($items as $item)
                @php
                    $prefix = explode('.', $item['route'])[0];
                    $isActive = $item['route'] === 'dashboard'
                        ? request()->routeIs('dashboard')
                        : request()->routeIs($prefix . '.*');
                @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ $isActive ? 'bg-mgc-navy-light text-white border-l-4 border-mgc-gold pl-2.5' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ $isActive ? 'text-mgc-gold-light' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $item['icon'] }}"/>
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </span>
                    @if ($item['badge'])
                        <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded {{ $item['badgeClass'] }}">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-white/10 text-xs text-slate-400">
            <div class="flex items-center justify-between">
                <span>Entorno Local</span>
                <span class="inline-flex items-center gap-1 text-emerald-400 font-medium">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    mgc.test
                </span>
            </div>
        </div>
    </aside>

    {{-- Backdrop mobile --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

    {{-- Main content --}}
    <div class="flex-1 flex flex-col lg:pl-64 min-w-0">
        {{-- Top bar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Menú">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-bold text-mgc-navy truncate">@yield('header', 'Panel de Control')</h1>
                    @hasSection('subheader')
                        <p class="text-xs text-slate-500 truncate">@yield('subheader')</p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('polizas.create') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-mgc-navy hover:bg-mgc-navy-light text-white text-xs sm:text-sm font-semibold shadow-sm transition">
                    <svg class="w-4 h-4 text-mgc-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Nueva Póliza</span>
                </a>
                <a href="{{ route('clientes.create') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-medium transition">
                    <span>+ Cliente</span>
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
            @if (session('success'))
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                    <span class="font-medium">{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    <div class="font-semibold mb-1">Revisá los siguientes campos:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.toggle('hidden');
        }
    </script>
</body>
</html>
