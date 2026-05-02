<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Barbería Oswal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --gold: #C9A84C;
            --gold-light: #E8C97A;
            --stone-900: #1C1917;
            --stone-800: #292524;
            --stone-500: #78716c;
            --stone-400: #a8a29e;
        }
        /* Fuerza visibilidad en hover */
        .hover\:bg-gold:hover { background-color: var(--gold) !important; color: var(--stone-900) !important; }
        .hover\:bg-gold:hover * { color: var(--stone-900) !important; }
        
        .bg-stone-900 { background-color: var(--stone-900) !important; color: white !important; }
        .bg-stone-900:hover { background-color: var(--gold) !important; color: var(--stone-900) !important; }
        .bg-stone-900:hover * { color: var(--stone-900) !important; }

        .text-gold { color: var(--gold) !important; }
        
        /* Modales y otros elementos */
        .group:hover .group-hover\:text-stone-900 { color: var(--stone-900) !important; }
    </style>
</head>
<body class="bg-stone-50 text-stone-900 antialiased font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-stone-900 text-stone-300 flex-shrink-0 flex flex-col border-r border-stone-800 shadow-xl z-10 transition-all duration-300">
            <div class="h-24 flex items-center justify-center border-b border-stone-800 p-4">
                <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-16 w-auto" style="filter: brightness(1.2) contrast(1.1) drop-shadow(0 0 8px rgba(201,168,76,0.3));">
            </div>
            <nav class="flex-1 py-6 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center px-8 py-3 {{ request()->routeIs('dashboard') ? 'bg-stone-800 text-gold border-r-4 border-gold bg-opacity-10' : 'hover:bg-stone-800/50 hover:text-white transition' }}">
                    <span class="text-xs font-black uppercase tracking-[0.2em]">Dashboard</span>
                </a>
                <a href="{{ route('admin.appointments') }}" class="flex items-center px-8 py-3 {{ request()->routeIs('admin.appointments') ? 'bg-stone-800 text-gold border-r-4 border-gold bg-opacity-10' : 'hover:bg-stone-800/50 hover:text-white transition' }}">
                    <span class="text-xs font-black uppercase tracking-[0.2em]">Citas</span>
                </a>
                <a href="{{ route('admin.inventory') }}" class="flex items-center px-8 py-3 {{ request()->routeIs('admin.inventory') ? 'bg-stone-800 text-gold border-r-4 border-gold bg-opacity-10' : 'hover:bg-stone-800/50 hover:text-white transition' }}">
                    <span class="text-xs font-black uppercase tracking-[0.2em]">Inventario</span>
                </a>
                <a href="{{ route('admin.sales') }}" class="flex items-center px-8 py-3 {{ request()->routeIs('admin.sales') ? 'bg-stone-800 text-gold border-r-4 border-gold bg-opacity-10' : 'hover:bg-stone-800/50 hover:text-white transition' }}">
                    <span class="text-xs font-black uppercase tracking-[0.2em]">Ventas (POS)</span>
                </a>
                <a href="{{ route('admin.expenses') }}" class="flex items-center px-8 py-3 {{ request()->routeIs('admin.expenses') ? 'bg-stone-800 text-gold border-r-4 border-gold bg-opacity-10' : 'hover:bg-stone-800/50 hover:text-white transition' }}">
                    <span class="text-xs font-black uppercase tracking-[0.2em]">Gastos</span>
                </a>
                <a href="{{ route('admin.professionals') }}" class="flex items-center px-8 py-3 {{ request()->routeIs('admin.professionals') ? 'bg-stone-800 text-gold border-r-4 border-gold bg-opacity-10' : 'hover:bg-stone-800/50 hover:text-white transition' }}">
                    <span class="text-xs font-black uppercase tracking-[0.2em]">Profesionales</span>
                </a>
                <a href="{{ route('admin.services') }}" class="flex items-center px-8 py-3 {{ request()->routeIs('admin.services*') ? 'bg-stone-800 text-gold border-r-4 border-gold bg-opacity-10' : 'hover:bg-stone-800/50 hover:text-white transition' }}">
                    <span class="text-xs font-black uppercase tracking-[0.2em]">Servicios</span>
                </a>
            </nav>
            <div class="p-6 border-t border-stone-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left text-[10px] font-black uppercase tracking-widest text-stone-500 hover:text-red-400 transition">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col bg-stone-50 overflow-hidden">
            <!-- Header -->
            <header class="h-20 bg-white border-b border-stone-200 flex items-center justify-between px-10 flex-shrink-0 shadow-sm z-20">
                <div class="flex items-center gap-8">
                    <h2 class="text-lg font-black text-stone-900 uppercase tracking-widest">@yield('header', 'Dashboard')</h2>
                    @yield('header_actions')
                </div>
                <div class="flex items-center gap-6">
                    <!-- Notifications -->
                    <div class="relative" x-data="{ open: false, hasNotifications: {{ ($stats['total_notifications'] ?? 0) > 0 ? 'true' : 'false' }} }">
                        <button @click="open = !open; if(open && hasNotifications) { markNotificationsAsRead(); }" 
                                class="p-2 text-stone-950 hover:text-gold transition-all relative focus:outline-none group">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 transition-transform group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <template x-if="hasNotifications">
                                <span id="notif-badge" class="absolute top-1 right-1 bg-red-600 text-white text-[9px] font-black h-5 w-5 rounded-full flex items-center justify-center border-2 border-white shadow-lg animate-bounce">
                                    {{ $stats['total_notifications'] }}
                                </span>
                            </template>
                        </button>
                        <!-- Dropdown -->
                        <div x-show="open" @click.away="open = false" style="display: none;"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 mt-4 w-[400px] bg-white rounded-2xl shadow-2xl border border-stone-100 z-50 overflow-hidden">
                            
                            <!-- Alertas de Stock -->
                            @if(($stats['low_stock_count'] ?? 0) > 0)
                            <div class="px-6 py-4 border-b border-orange-50 bg-orange-50/30 flex justify-between items-center">
                                <span class="text-[10px] font-black uppercase tracking-widest text-orange-700">Stock Crítico ({{ $stats['low_stock_count'] }})</span>
                                <span class="text-[8px] font-bold text-white bg-orange-600 px-2 py-0.5 rounded-full uppercase tracking-tighter">Acción Requerida</span>
                            </div>
                            <div class="border-b border-stone-100">
                                @foreach($stats['low_stock_products'] as $p)
                                <a href="{{ route('admin.inventory') }}" class="flex items-center gap-4 px-6 py-4 hover:bg-orange-50/50 transition-all border-b border-orange-50/30 last:border-0 group">
                                    <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center text-orange-600 font-black text-[10px] group-hover:scale-110 transition-transform">
                                        {{ $p->stock }}
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-black text-stone-900 group-hover:text-orange-700 uppercase tracking-widest">Quedan pocas unidades</p>
                                        <p class="text-[9px] text-stone-500 font-bold mt-0.5 uppercase tracking-wider italic">{{ $p->name }} (REF: {{ $p->sku ?? 'SIN SKU' }})</p>
                                    </div>
                                    <svg class="w-4 h-4 text-orange-300 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                                @endforeach
                            </div>
                            @endif

                            <div class="px-6 py-4 border-b border-stone-50 bg-stone-50/50 flex justify-between items-center">
                                <span class="text-[10px] font-black uppercase tracking-widest text-stone-800">Citas por Atender ({{ $stats['unread_appointments'] }})</span>
                                <span class="text-[9px] font-bold text-gold bg-gold/10 px-2 py-0.5 rounded-full uppercase tracking-tighter">Click para detalle</span>
                            </div>
                            <div class="max-h-[300px] overflow-y-auto">
                                @forelse($stats['unread_list'] ?? [] as $notif)
                                    <a href="{{ route('admin.appointments') }}" class="block px-6 py-5 hover:bg-gold/5 transition-all border-b border-stone-50 last:border-0 group">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <p class="text-[11px] font-black text-stone-900 group-hover:text-gold transition-colors leading-tight uppercase tracking-widest">
                                                    Nueva cita agendada por <span class="text-gold">{{ $notif->client_name }}</span>
                                                </p>
                                                <p class="text-[9px] text-stone-500 font-bold mt-1.5 uppercase tracking-wider italic">Servicio: {{ $notif->service->name }}</p>
                                            </div>
                                            <div class="text-right ml-4">
                                                <p class="text-[10px] font-black text-white bg-stone-900 px-2 py-1 rounded shadow-sm tracking-tighter">{{ $notif->scheduled_at->format('H:i') }}</p>
                                                <p class="text-[8px] text-stone-400 mt-1 uppercase tracking-tighter font-black group-hover:text-gold transition-colors italic">Ver detalle →</p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    @if(($stats['low_stock_count'] ?? 0) == 0)
                                    <div class="px-6 py-12 text-center">
                                        <div class="w-12 h-12 bg-stone-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-stone-100">
                                            <svg class="w-6 h-6 text-stone-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-[10px] uppercase tracking-[0.2em] text-stone-400 font-black italic">Sin actividad pendiente</p>
                                    </div>
                                    @endif
                                @endforelse
                            </div>
                            <div class="p-4 border-t border-stone-50 text-center bg-stone-50/20">
                                <a href="{{ route('admin.appointments') }}" class="text-[10px] font-black text-gold uppercase tracking-widest hover:underline transition-all">Gestión completa de citas</a>
                            </div>
                        </div>
                    </div>
                    <!-- Profile -->
                    <div class="flex items-center gap-3 pl-6 border-l border-stone-200 h-10">
                        <div class="text-right">
                            <p class="text-[11px] font-black text-stone-900 leading-tight uppercase tracking-tighter">{{ Auth::user()->name }}</p>
                            <p class="text-[9px] font-bold text-stone-400 uppercase tracking-widest">Administrador</p>
                        </div>
                        <div class="h-9 w-9 bg-gold rounded-full flex items-center justify-center text-stone-900 shadow-md border-2 border-white overflow-hidden">
                            <!-- Icono de Usuario Elegante (Dorado sobre Blanco/Stone) -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="p-10 flex-1 overflow-auto bg-stone-50/50">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function markNotificationsAsRead() {
            // El badge se refrescará con la siguiente carga/recarga o podemos forzar su ocultamiento parcial
            const count = {{ $stats['unread_appointments'] ?? 0 }};
            const stockCount = {{ $stats['low_stock_count'] ?? 0 }};
            
            if (count > 0 && stockCount === 0) {
                const badge = document.getElementById('notif-badge');
                if (badge) {
                    badge.style.opacity = '0';
                    setTimeout(() => badge.remove(), 300);
                }
            } else if (count > 0 && stockCount > 0) {
                // Actualizar número del badge al stockCount
                const badge = document.getElementById('notif-badge');
                if (badge) badge.innerText = stockCount;
            }

            fetch('{{ route("admin.notifications.markAsRead") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            }).catch(e => console.error("Error marking all as read", e));
        }

        // Script de Autorefresco Inteligente (Cada 60 segundos)
        setInterval(() => {
            // Solo recargamos si no hay modales abiertos o si el usuario no está escribiendo
            if (!document.querySelector('.modal-open') && !document.activeElement.tagName.match(/INPUT|TEXTAREA/)) {
                console.log('Autorefresco dinámico de citas...');
                location.reload();
            }
        }, 60000);

        function handleNotif(id, action) {
            const url = action === 'confirm' 
                ? `/admin/appointments/${id}/confirm` 
                : `/admin/appointments/${id}/see`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = document.getElementById(`notif-item-${id}`);
                    if (item) {
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(20px)';
                        setTimeout(() => item.remove(), 300);
                    }
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>
