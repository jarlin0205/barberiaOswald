@extends('layouts.admin')

@section('header', 'Centro de Mando Administrativo')

@section('content')
<div x-data="{ 
    activeModal: null,
    checkoutAppointment: null,
    rescheduleAppointment: null,
    actionsAppointment: null,
    paymentMethod: 'cash',
    selectedProducts: [],
    
    openActions(app) {
        this.actionsAppointment = app;
        this.activeModal = 'actions_modal';
    },

    openCheckout(app) {
        this.checkoutAppointment = app;
        this.selectedProducts = [];
        this.paymentMethod = 'cash';
        this.activeModal = 'checkout_modal';
    },
    
    addProduct(prod) {
        let existing = this.selectedProducts.find(p => p.id === prod.id);
        if (existing) {
            existing.quantity++;
        } else {
            this.selectedProducts.push({
                id: prod.id,
                name: prod.name,
                price: parseFloat(prod.price),
                quantity: 1
            });
        }
    },
    
    removeProduct(index) {
        this.selectedProducts.splice(index, 1);
    },
    
    get checkoutTotal() {
        let servicePrice = parseFloat(this.checkoutAppointment?.service?.price || 0);
        let productsTotal = this.selectedProducts.reduce((sum, p) => sum + (p.price * p.quantity), 0);
        return servicePrice + productsTotal;
    },

    printReport() {
        window.print();
    }
}" class="space-y-12 no-print-container">
    
    <!-- Grid de Estadísticas Interactivas -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <!-- Stat 1: Citas Hoy -->
        <button @click="activeModal = 'today_appointments'" class="group bg-white p-6 rounded-none shadow-sm border border-stone-100 flex flex-col justify-between hover:border-gold hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-stone-50 group-hover:bg-gold/10 -mr-6 -mt-6 rotate-45 transition-colors"></div>
            <div class="mb-4">
                <p class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400 mb-1 group-hover:text-gold transition-colors">Citas para Hoy</p>
                <h3 class="text-3xl font-black text-stone-900 leading-none">{{ $stats['appointments_today_count'] ?? 0 }}</h3>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[8px] font-black uppercase tracking-widest text-stone-300 group-hover:text-stone-500 transition-colors">Ver Detalles</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        </button>

        <!-- Stat 2: Ventas Hoy -->
        <button @click="activeModal = 'today_sales'" class="group bg-white p-6 rounded-none shadow-sm border border-stone-100 flex flex-col justify-between hover:border-green-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-stone-50 group-hover:bg-green-50 -mr-6 -mt-6 rotate-45 transition-colors"></div>
            <div class="mb-4">
                <p class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400 mb-1 group-hover:text-green-600 transition-colors">Ingresos del Día</p>
                <h3 class="text-3xl font-black text-stone-900 leading-none">${{ number_format($stats['sales_today_sum'] ?? 0, 0) }}</h3>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[8px] font-black uppercase tracking-widest text-stone-300 group-hover:text-stone-500 transition-colors">Cierre de Caja</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </button>

        <!-- Stat 3: Gastos Mes -->
        <button @click="activeModal = 'month_expenses'" class="group bg-white p-6 rounded-none shadow-sm border border-stone-100 flex flex-col justify-between hover:border-red-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-stone-50 group-hover:bg-red-50 -mr-6 -mt-6 rotate-45 transition-colors"></div>
            <div class="mb-4">
                <p class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400 mb-1 group-hover:text-red-600 transition-colors">Gastos del Mes</p>
                <h3 class="text-3xl font-black text-stone-900 leading-none">${{ number_format($stats['expenses_month_sum'] ?? 0, 0) }}</h3>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[8px] font-black uppercase tracking-widest text-stone-300 group-hover:text-stone-500 transition-colors">Control de Egreso</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </button>

        <!-- Stat 4: Barberos -->
        <button @click="activeModal = 'all_professionals'" class="group bg-white p-6 rounded-none shadow-sm border border-stone-100 flex flex-col justify-between hover:border-indigo-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-stone-50 group-hover:bg-indigo-50 -mr-6 -mt-6 rotate-45 transition-colors"></div>
            <div class="mb-4">
                <p class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400 mb-1 group-hover:text-indigo-600 transition-colors">Staff Activo</p>
                <h3 class="text-3xl font-black text-stone-900 leading-none">{{ $stats['total_professionals_count'] ?? 0 }}</h3>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[8px] font-black uppercase tracking-widest text-stone-300 group-hover:text-stone-500 transition-colors">Disponibilidad</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </button>

        <!-- Stat 5: Reportes y PDF -->
        <button @click="activeModal = 'reports_panel'" class="group bg-stone-900 p-6 rounded-none shadow-2xl border border-stone-800 flex flex-col justify-between hover:bg-gold transition-all duration-300 transform hover:-translate-y-1 text-left relative overflow-hidden">
            <div class="absolute top-0 right-0 w-12 h-12 bg-white/5 -mr-6 -mt-6 rotate-45"></div>
            <div class="mb-4">
                <p class="text-[9px] font-black uppercase tracking-[0.2em] mb-1 group-hover:text-stone-900/60 transition-colors text-white/50">Reportes Pro</p>
                <h3 class="text-xl font-black leading-none text-gold group-hover:text-stone-900 transition-colors">GENERAR PDF</h3>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[8px] font-black uppercase tracking-widest text-white/40 group-hover:text-stone-900/60 transition-colors">Imprimir Estado</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gold group-hover:text-stone-900 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
            </div>
        </button>
    </div>

    <!-- Citas Más Recientes Table -->
    <div class="bg-white rounded-none shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-stone-50 bg-stone-50/10 flex items-center justify-between">
            <h4 class="text-xs font-black uppercase tracking-[0.3em] text-stone-900">Agenda Inmediata</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-stone-400">Cliente / Fecha</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-stone-400">Barbero</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-stone-400">Servicio</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-stone-400 text-center">Gestión / Tiempo</th>
                        <th class="px-8 py-4 text-[10px] font-bold uppercase tracking-widest text-stone-400 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 italic">
                    @forelse($recentAppointments ?? [] as $appointment)
                        <tr class="{{ !$appointment->is_read ? 'bg-gold/5' : '' }} hover:bg-stone-50 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-2">
                                    <p class="text-[11px] font-black text-stone-900 uppercase tracking-widest">{{ $appointment->client_name }}</p>
                                    @if(!$appointment->is_read)
                                        <span class="bg-gold text-black text-[7px] font-black px-1 rounded-sm tracking-tighter animate-pulse">NUEVA</span>
                                    @endif
                                    <span class="px-2 py-0.5 text-[7px] font-black uppercase tracking-widest 
                                        {{ $appointment->status === 'Agendada' ? 'bg-amber-100 text-amber-700' : '' }}
                                        {{ $appointment->status === 'Confirmada' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $appointment->status === 'Completada' ? 'bg-green-100 text-green-700' : '' }}
                                        {{ $appointment->status === 'Cancelada' ? 'bg-red-100 text-red-700' : '' }}
                                    ">
                                        {{ $appointment->status }}
                                    </span>
                                </div>
                                <p class="text-[9px] text-stone-400 font-bold tracking-widest lowercase">{{ $appointment->scheduled_at->translatedFormat('d M, Y — H:i') }}</p>
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-[10px] text-stone-900 font-black uppercase tracking-widest">{{ $appointment->professional->name }}</span>
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">{{ $appointment->service->name }}</span>
                            </td>
                            <td class="px-8 py-4 text-center">
                                @php
                                    $isUrgent = $appointment->scheduled_at->diffInHours(now()) < 2 && $appointment->scheduled_at->isFuture();
                                @endphp
                                <span class="inline-flex items-center px-4 py-1 border text-[9px] font-black uppercase tracking-widest transition-all {{ $isUrgent ? 'bg-red-50 text-red-600 border-red-100 animate-pulse' : 'bg-stone-50 text-stone-400 border-stone-100' }}">
                                    {{ $appointment->time_until }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-right">
                                <button @click="openActions({{ json_encode($appointment) }})" class="bg-stone-900 text-white px-5 py-2 text-[9px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-sm border border-stone-900">
                                    Acciones
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-16 text-center text-[10px] font-black uppercase tracking-[0.2em] text-stone-300 italic">No hay citas registradas próximamente.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- AREA DE MODALES ADAPTATIVOS -->
    <template x-teleport="body">
        <div x-show="activeModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-stone-950/70 backdrop-blur-md"
             style="display: none;">
            
            <div @click.away="activeModal = null" class="bg-white w-full max-w-4xl max-h-[90vh] overflow-hidden shadow-2xl border border-stone-200 flex flex-col">
                <!-- Header Modal -->
                <div class="p-8 border-b border-stone-100 flex justify-between items-center bg-stone-50/50">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-gold/10 rounded-full flex items-center justify-center text-gold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-black uppercase tracking-[0.4em] text-stone-900" x-text="activeModal.replace('_', ' ').toUpperCase()"></h4>
                            <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest mt-1">Detalle operativo del sistema</p>
                        </div>
                    </div>
                    <button @click="activeModal = null" class="text-stone-300 hover:text-stone-900 transition-colors p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Content Modal -->
                <div class="p-8 overflow-y-auto flex-1 custom-scrollbar" id="printable-area">
                    <!-- MODAL: ACCIONES DE CITA -->
                    <div x-show="activeModal === 'actions_modal'" class="space-y-5">
                        <template x-if="actionsAppointment">
                            <div class="space-y-5">
                                <!-- Info de la cita -->
                                <!-- Encabezado Negro + Dorado -->
                                <div class="p-6 space-y-2" style="background: #111;">
                                    <div class="flex items-start justify-between">
                                        <div class="space-y-1 flex-1">
                                            <p class="text-[11px] font-black text-white uppercase tracking-[0.3em]" x-text="actionsAppointment.client_name"></p>
                                            <p class="text-[9px] font-bold tracking-widest uppercase text-stone-400" x-text="actionsAppointment.service?.name + ' — ' + actionsAppointment.professional?.name"></p>
                                            <p class="text-[10px] font-black tracking-widest flex items-center gap-1.5" style="color: #D4AF37">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                <span x-text="actionsAppointment.scheduled_at ? new Date(actionsAppointment.scheduled_at).toLocaleString('es-CO') : ''"></span>
                                            </p>
                                        </div>
                                        <span class="px-2.5 py-1 text-[8px] font-black uppercase tracking-[0.2em] ml-4 shrink-0"
                                            :class="{
                                                'text-black': actionsAppointment.status === 'Agendada',
                                                'text-white': actionsAppointment.status !== 'Agendada'
                                            }"
                                            :style="{
                                                background: actionsAppointment.status === 'Agendada' ? '#D4AF37' :
                                                            actionsAppointment.status === 'Confirmada' ? '#1D4ED8' :
                                                            actionsAppointment.status === 'Completada' ? '#065F46' :
                                                            '#991B1B'
                                            }"
                                            x-text="actionsAppointment.status">
                                        </span>
                                    </div>
                                </div>

                                <!-- Separador dorado -->
                                <div style="height: 2px; background: linear-gradient(to right, #D4AF37, transparent);"></div>

                                <div class="space-y-3 px-1">
                                <!-- CANCELADA: solo Eliminar -->
                                <template x-if="actionsAppointment.status === 'Cancelada'">
                                    <div class="space-y-3">
                                        <p class="text-[9px] font-black uppercase tracking-widest text-stone-400 text-center border border-stone-200 py-2">⚠ Registro Cancelado</p>
                                        <form :action="'/admin/appointments/' + actionsAppointment.id + '/delete'" method="POST" onsubmit="return confirm('¿Eliminar permanentemente esta cita?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-full text-white py-4 text-[10px] font-black uppercase tracking-[0.3em] active:scale-95 transition-all shadow-lg flex items-center justify-center gap-3" style="background:#991B1B" onmouseenter="this.style.background='#7F1D1D'" onmouseleave="this.style.background='#991B1B'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                                Eliminar Definitivamente
                                            </button>
                                        </form>
                                    </div>
                                </template>

                                <!-- ACTIVA (Agendada / Confirmada) -->
                                <template x-if="actionsAppointment.status !== 'Cancelada' && actionsAppointment.status !== 'Completada'">
                                    <div class="space-y-3">
                                        <!-- COMPLETAR Y COBRAR → DORADO SOBRE NEGRO -->
                                        <button @click="openCheckout(actionsAppointment); actionsAppointment = null" class="w-full py-4 text-[10px] font-black uppercase tracking-[0.3em] active:scale-95 transition-all shadow-lg flex items-center justify-center gap-3" style="background:#D4AF37; color:#111" onmouseenter="this.style.background='#b8962e'" onmouseleave="this.style.background='#D4AF37'">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                            </svg>
                                            Completar y Cobrar
                                        </button>
                                        <!-- REPROGRAMAR → NEGRO CON BORDE DORADO -->
                                        <button @click="rescheduleAppointment = actionsAppointment; activeModal = 'reschedule_modal'" class="w-full py-4 text-[10px] font-black uppercase tracking-[0.3em] active:scale-95 transition-all flex items-center justify-center gap-3 border-2" style="background:#111; color:#D4AF37; border-color:#D4AF37" onmouseenter="this.style.background='#1f1f1f'" onmouseleave="this.style.background='#111'">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Reprogramar Cita
                                        </button>
                                        <!-- CANCELAR → ROJO OSCURO -->
                                        <form :action="'/admin/appointments/' + actionsAppointment.id + '/cancel'" method="POST" onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?')">
                                            @csrf
                                            <button type="submit" class="w-full text-white py-4 text-[10px] font-black uppercase tracking-[0.3em] active:scale-95 transition-all shadow-lg flex items-center justify-center gap-3" style="background:#991B1B" onmouseenter="this.style.background='#7F1D1D'" onmouseleave="this.style.background='#991B1B'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Cancelar Cita
                                            </button>
                                        </form>
                                    </div>
                                </template>

                                <!-- COMPLETADA -->
                                <template x-if="actionsAppointment.status === 'Completada'">
                                    <div class="p-5 flex items-center gap-4" style="background:#D4AF3715; border-left: 4px solid #D4AF37">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 shrink-0" style="color:#D4AF37" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div>
                                            <p class="text-[10px] font-black uppercase tracking-widest" style="color:#111">Servicio Completado y Cobrado</p>
                                            <p class="text-[9px] font-bold mt-0.5 text-stone-500">No se pueden realizar más acciones.</p>
                                        </div>
                                    </div>
                                </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- MODAL: REPROGRAMAR CITA -->
                    <div x-show="activeModal === 'reschedule_modal'" class="space-y-6">
                        <template x-if="rescheduleAppointment">
                            <form :action="'/admin/appointments/' + rescheduleAppointment.id + '/reschedule'" method="POST" class="space-y-6">
                                @csrf
                                <div class="grid grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400">Nueva Fecha</label>
                                        <input type="date" name="new_date" required class="w-full bg-stone-50 border border-stone-100 p-4 text-[11px] font-bold text-stone-900 focus:border-gold outline-none transition-all">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400">Nueva Hora</label>
                                        <input type="time" name="new_time" required class="w-full bg-stone-50 border border-stone-100 p-4 text-[11px] font-bold text-stone-900 focus:border-gold outline-none transition-all">
                                    </div>
                                </div>
                                <div class="bg-amber-50 border-l-2 border-amber-400 p-4">
                                    <p class="text-[9px] text-amber-700 font-bold leading-relaxed">
                                        <span class="font-black uppercase tracking-widest">Aviso:</span> Al reprogramar, la cita volverá automáticamente al estado <span class="uppercase">AGENDADA</span> para su posterior confirmación.
                                    </p>
                                </div>
                                <button type="submit" class="w-full bg-stone-900 text-white py-4 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-gold hover:text-stone-900 transition-all shadow-xl border border-stone-900">Actualizar Cita</button>
                            </form>
                        </template>
                    </div>

                    <!-- MODAL: CHECKOUT DE PAGO -->
                    <div x-show="activeModal === 'checkout_modal'" class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <template x-if="checkoutAppointment">
                            <div class="space-y-8 h-full">
                                <div class="border-b border-stone-100 pb-4">
                                    <h5 class="text-[12px] font-black text-stone-900 uppercase tracking-widest" x-text="checkoutAppointment.client_name"></h5>
                                    <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest mt-1" x-text="checkoutAppointment.service.name + ' — $' + checkoutAppointment.service.price"></p>
                                </div>

                                <!-- Carrito de Productos -->
                                <div class="space-y-4">
                                    <h6 class="text-[9px] font-black text-stone-400 uppercase tracking-widest">¿Añadir Productos?</h6>
                                    <div class="max-h-48 overflow-y-auto custom-scrollbar border border-stone-100 p-2 space-y-2 bg-stone-50/30">
                                        @foreach($allProducts ?? [] as $product)
                                            <div class="flex items-center justify-between p-2 hover:bg-white transition-colors">
                                                <div class="flex flex-col">
                                                    <span class="text-[10px] font-bold text-stone-900">{{ $product->name }}</span>
                                                    <span class="text-[8px] text-gold font-black">${{ number_format($product->price, 0) }}</span>
                                                </div>
                                                <button @click="addProduct({{ json_encode($product) }})" class="w-6 h-6 bg-stone-900 text-white flex items-center justify-center hover:bg-gold hover:text-white transition-all text-sm font-black">+</button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Resumen Carrito -->
                                <div class="space-y-3">
                                    <h6 class="text-[9px] font-black text-stone-400 uppercase tracking-widest">Items Adicionales</h6>
                                    <template x-for="(item, index) in selectedProducts" :key="index">
                                        <div class="flex items-center justify-between py-2 border-b border-stone-50">
                                            <p class="text-[10px] text-stone-600"><span x-text="item.quantity"></span> x <span x-text="item.name"></span></p>
                                            <div class="flex items-center gap-4">
                                                <span class="text-[10px] font-black text-stone-900" x-text="'$' + (item.price * item.quantity)"></span>
                                                <button @click="removeProduct(index)" class="text-red-400 hover:text-red-700 font-black text-[9px]">X</button>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="selectedProducts.length === 0">
                                        <p class="text-[9px] text-stone-300 italic">No hay productos adicionales.</p>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <div class="bg-stone-50/50 p-8 border border-stone-100 h-full flex flex-col justify-between">
                            <form :action="'/admin/appointments/' + checkoutAppointment?.id + '/complete'" method="POST" class="space-y-8 flex-1 flex flex-col justify-between">
                                @csrf
                                <div class="space-y-8">
                                    <div class="space-y-4">
                                        <label class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400">Método de Pago</label>
                                        <div class="grid grid-cols-1 gap-2">
                                            <label class="flex items-center gap-2 p-3 bg-white border border-stone-100 cursor-pointer hover:border-gold transition-all">
                                                <input type="radio" name="payment_method" value="cash" x-model="paymentMethod" class="accent-gold">
                                                <span class="text-[10px] font-black uppercase tracking-widest text-stone-600">Efectivo</span>
                                            </label>
                                            <label class="flex items-center gap-2 p-3 bg-white border border-stone-100 cursor-pointer hover:border-gold transition-all">
                                                <input type="radio" name="payment_method" value="card" x-model="paymentMethod" class="accent-gold">
                                                <span class="text-[10px] font-black uppercase tracking-widest text-stone-600">Cuenta / Transferencia</span>
                                            </label>
                                            <label class="flex items-center gap-2 p-3 bg-white border border-stone-100 cursor-pointer hover:border-gold transition-all">
                                                <input type="radio" name="payment_method" value="hybrid" x-model="paymentMethod" class="accent-gold">
                                                <span class="text-[10px] font-black uppercase tracking-widest text-stone-600">Híbrido (Efectivo + Otros)</span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Productos invisibles p/ post -->
                                    <template x-for="(item, index) in selectedProducts">
                                        <div>
                                            <input type="hidden" :name="'products['+index+'][id]'" :value="item.id">
                                            <input type="hidden" :name="'products['+index+'][quantity]'" :value="item.quantity">
                                        </div>
                                    </template>
                                </div>

                                <div class="pt-8 border-t border-stone-100 space-y-6">
                                    <div class="flex items-center justify-between mb-4">
                                        <p class="text-[10px] font-black uppercase text-stone-400">Total a Cobrar</p>
                                        <p class="text-3xl font-black text-stone-900 tracking-tighter" x-text="'$' + checkoutTotal"></p>
                                    </div>
                                    <button type="submit" class="w-full bg-gold text-stone-900 py-6 text-[11px] font-black uppercase tracking-[0.4em] hover:bg-stone-900 hover:text-white transition-all shadow-2xl transform active:scale-95">Finalizar y Registrar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- DETALLE: CITAS HOY -->
                    <div x-show="activeModal === 'today_appointments'" class="space-y-4">
                        <table class="w-full text-left border-separate border-spacing-y-2">
                            <tbody class="divide-y-0">
                                @forelse($todayAppointments ?? [] as $app)
                                <tr class="bg-stone-50/50 border border-stone-100">
                                    <td class="px-6 py-4 rounded-l-none border-l border-y border-stone-100">
                                        <p class="text-[11px] font-black text-stone-900 uppercase tracking-widest">{{ $app->client_name }}</p>
                                        <p class="text-[10px] font-bold text-gold">{{ $app->scheduled_at->format('H:i') }}</p>
                                    </td>
                                    <td class="px-6 py-4 border-y border-stone-100">
                                        <span class="text-[10px] font-black text-stone-600 uppercase tracking-widest">{{ $app->professional->name }}</span>
                                    </td>
                                    <td class="px-6 py-4 border-y border-stone-100">
                                        <span class="text-[9px] font-black text-stone-400 uppercase tracking-widest border border-stone-200 px-2 py-0.5">{{ $app->service->name }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right rounded-r-none border-r border-y border-stone-100 px-3 py-1 text-[8px] font-black uppercase tracking-widest">
                                        <span class="{{ $app->status === 'agendada' ? 'text-amber-500' : 'text-green-500' }}">{{ $app->status }}</span>
                                    </td>
                                </tr>
                                @empty
                                <div class="text-center py-12 text-[10px] font-black uppercase tracking-widest text-stone-300 italic">No hay citas para el día de hoy.</div>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- DETALLE: VENTAS HOY -->
                    <div x-show="activeModal === 'today_sales'" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                            @forelse($todaySales ?? [] as $sale)
                                <div class="bg-stone-50 p-4 border border-stone-100 relative overflow-hidden group">
                                    <div class="absolute top-0 right-0 w-8 h-8 bg-green-500/5 -mr-4 -mt-4 rotate-45 transform group-hover:scale-150 transition-transform"></div>
                                    <div class="mb-2">
                                        @foreach($sale->items as $item)
                                            <p class="text-[9px] font-black text-stone-400 uppercase tracking-widest leading-tight">
                                                {{ $item->service->name ?? $item->product->name ?? 'Venta' }} x {{ $item->quantity }}
                                            </p>
                                        @endforeach
                                    </div>
                                    <p class="text-lg font-black text-stone-900 tracking-tighter">${{ number_format($sale->total, 0) }}</p>
                                    <div class="flex items-center justify-between mt-2">
                                        <div class="flex flex-col">
                                            <p class="text-[8px] text-stone-400 font-bold uppercase tracking-widest">{{ $sale->payment_method }}</p>
                                            @if($sale->professional)
                                                <p class="text-[7px] text-gold font-black uppercase tracking-tighter mt-0.5">Prof: {{ $sale->professional->name }}</p>
                                            @endif
                                        </div>
                                        <p class="text-[8px] text-stone-300 font-bold uppercase tracking-widest">{{ $sale->created_at->format('H:i') }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-12 text-[10px] font-black uppercase tracking-widest text-stone-300 italic">No se registran ventas hoy aún.</div>
                            @endforelse
                        </div>
                    </div>

                    <!-- DETALLE: GASTOS MES -->
                    <div x-show="activeModal === 'month_expenses'" class="space-y-4">
                        @forelse($monthExpenses ?? [] as $expense)
                            <div class="flex items-center justify-between p-5 border border-stone-100 bg-white">
                                <div class="flex items-center gap-4">
                                    <div class="w-2 h-10 bg-red-500/20"></div>
                                    <div>
                                        <h5 class="text-[11px] font-black text-stone-900 uppercase tracking-widest">{{ $expense->description }}</h5>
                                        <p class="text-[9px] text-stone-400 font-bold italic">{{ $expense->date->format('d M, Y') }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-black text-red-600 tracking-tighter">${{ number_format($expense->amount, 0) }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-12 text-[10px] font-black uppercase tracking-widest text-stone-300 italic">No hay gastos registrados en el mes.</div>
                        @endforelse
                    </div>

                    <!-- DETALLE: BARBEROS -->
                    <div x-show="activeModal === 'all_professionals'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($allProfessionals ?? [] as $pro)
                            <div class="flex items-center gap-6 p-6 border border-stone-100 bg-stone-50/20 group hover:border-gold transition-colors">
                                <div class="w-12 h-12 bg-gold flex-shrink-0 flex items-center justify-center text-stone-900 text-sm font-black uppercase border-2 border-white shadow-md rounded-full group-hover:scale-110 transition-transform">
                                    {{ substr($pro->name, 0, 1) }}
                                </div>
                                <div class="flex-1">
                                    <h5 class="text-[11px] font-black text-stone-900 uppercase tracking-widest">{{ $pro->name }}</h5>
                                    <span class="text-[8px] text-stone-400 font-bold uppercase tracking-widest">Barbero Oficial</span>
                                </div>
                                <div class="w-3 h-3 bg-green-500 rounded-full border-2 border-white shadow-sm"></div>
                            </div>
                        @endforeach
                    </div>

                    <!-- DETALLE: PANEL DE REPORTES -->
                    <div x-show="activeModal === 'reports_panel'" class="space-y-12">
                        <div class="bg-stone-50 p-10 border border-stone-100 text-center relative overflow-hidden">
                            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5"></div>
                            <h2 class="text-2xl font-black text-stone-900 uppercase tracking-[0.4em] mb-4 relative z-10">Reporte Ejecutivo</h2>
                            <p class="text-[10px] text-stone-400 font-bold uppercase tracking-widest max-w-md mx-auto relative z-10">Resumen consolidado de operaciones, ingresos y egresos al {{ now()->translatedFormat('d \d\e F, Y') }}</p>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                            <div class="text-center p-6 border border-stone-50 bg-white">
                                <p class="text-[8px] font-black text-stone-400 uppercase tracking-widest mb-2">Total Citas</p>
                                <p class="text-2xl font-black text-stone-900 tracking-tighter">{{ count($todayAppointments) }}</p>
                            </div>
                            <div class="text-center p-6 border border-stone-50 bg-white">
                                <p class="text-[8px] font-black text-stone-400 uppercase tracking-widest mb-2">Ingresos Brutos</p>
                                <p class="text-2xl font-black text-green-600 tracking-tighter">${{ number_format($stats['sales_today_sum'], 0) }}</p>
                            </div>
                            <div class="text-center p-6 border border-stone-50 bg-white">
                                <p class="text-[8px] font-black text-stone-400 uppercase tracking-widest mb-2">Egresos Totales</p>
                                <p class="text-2xl font-black text-red-600 tracking-tighter">${{ number_format($stats['expenses_month_sum'], 0) }}</p>
                            </div>
                            <div class="text-center p-6 border border-stone-50 bg-white">
                                <p class="text-[8px] font-black text-stone-400 uppercase tracking-widest mb-2">Balance Neto</p>
                                <p class="text-2xl font-black text-stone-900 tracking-tighter">${{ number_format($stats['sales_today_sum'] - $stats['expenses_month_sum'], 0) }}</p>
                            </div>
                        </div>

                        <!-- Sección de firmas (Solo visible al imprimir) -->
                        <div class="hidden print:flex mt-32 justify-between px-20">
                            <div class="text-center border-t border-stone-300 pt-4 w-48">
                                <p class="text-[10px] font-black uppercase text-stone-900">Admin</p>
                            </div>
                            <div class="text-center border-t border-stone-300 pt-4 w-48">
                                <p class="text-[10px] font-black uppercase text-stone-900">Gerencia</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="p-8 border-t border-stone-100 flex gap-4 bg-stone-50/50">
                    <button @click="activeModal = null" class="flex-1 bg-stone-200 text-stone-900 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-stone-300 transition active:scale-95">Cerrar Panel</button>
                    <template x-if="activeModal === 'reports_panel'">
                        <button @click="printReport()" class="flex-1 bg-gold text-stone-900 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-stone-900 hover:text-white transition-all shadow-xl active:scale-95">Imprimir PDF</button>
                    </template>
                </div>
            </div>
        </div>
    </template>

    <!-- ESTILOS DE IMPRESIÓN PDF -->
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }
            #printable-area, #printable-area * {
                visibility: visible !important;
            }
            #printable-area {
                position: fixed !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                height: 100% !important;
                margin: 0 !important;
                padding: 40px !important;
                background: white !important;
                border: none !important;
                z-index: 9999 !important;
            }
            .no-print {
                display: none !important;
            }
            .no-print-container {
                display: block !important;
            }
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }
    </style>
</div>
@endsection
