@extends('layouts.admin')

@section('content')
<div x-data="{ 
    open: false, 
    actionsAppointment: null,
    rescheduleAppointment: null,
    completeAppointmentData: null,
    actionsModal: false,
    rescheduleModal: false,
    completeModal: false,
    appointment: { service_id: '', professional_id: '', client_name: '', client_phone: '', client_email: '', scheduled_at_date: '{{ date('Y-m-d') }}', scheduled_at_time: '{{ date('H:i') }}' },
    selectedProducts: [], // { id, name, price, quantity }
    payment_method: 'cash',
    cash_amount: 0,
    account_amount: 0,
    init() {
        if (@json($errors->any())) {
            // Determinar qué modal abrir basado en los errores o session
            if (@json($errors->hasAny(['client_name', 'client_phone', 'service_id']))) {
                this.open = true;
            } else if (@json($errors->hasAny(['new_date', 'new_time']))) {
                this.rescheduleModal = true;
            } else if (@json($errors->hasAny(['payment_method', 'cash_amount', 'account_amount']))) {
                this.completeModal = true;
            }
        }
    },
    
    openModal() {
        this.appointment = { service_id: '', professional_id: '', client_name: '', client_phone: '', client_email: '', scheduled_at_date: '{{ date('Y-m-d') }}', scheduled_at_time: '{{ date('H:i') }}' };
        this.open = true;
    },
    openActions(app) {
        this.actionsAppointment = app;
        this.actionsModal = true;
    },
    openReschedule(app) {
        this.rescheduleAppointment = app;
        this.actionsModal = false;
        this.rescheduleModal = true;
    },
    openComplete(app) {
        this.completeAppointmentData = app;
        if (app.sale) {
            this.payment_method = app.sale.payment_method;
            this.cash_amount = app.sale.cash_amount;
            this.account_amount = app.sale.account_amount;
            this.selectedProducts = (app.sale.items || [])
                .filter(item => item.product_id !== null)
                .map(item => ({
                    id: item.product_id,
                    name: item.product ? item.product.name : 'Producto Eliminado',
                    price: item.unit_price,
                    quantity: item.quantity
                }));
        } else {
            this.selectedProducts = [];
            this.payment_method = 'cash';
            this.cash_amount = 0;
            this.account_amount = 0;
        }
        this.actionsModal = false;
        this.completeModal = true;
    },
    addProduct(p) {
        const exists = this.selectedProducts.find(item => item.id === p.id);
        if (exists) {
            exists.quantity++;
        } else {
            this.selectedProducts.push({ id: p.id, name: p.name, price: p.price, quantity: 1 });
        }
    },
    removeProduct(index) {
        this.selectedProducts.splice(index, 1);
    },
    get completeTotal() {
        let t = parseFloat(this.completeAppointmentData?.service?.price || 0);
        this.selectedProducts.forEach(p => t += (parseFloat(p.price) * p.quantity));
        return t;
    }
}">
    <div class="bg-white border border-stone-200 shadow-sm rounded-none p-8">
        @if(session('success'))
            <div class="mb-8 bg-stone-900 border-l-4 border-gold p-6 flex flex-col md:flex-row justify-between items-center gap-6 animate-fade-in-down">
                <div class="flex items-center gap-4">
                    <div class="bg-gold/10 p-2 rounded-full">
                        <svg class="w-6 h-6 text-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-black uppercase tracking-widest text-white">{{ session('success') }}</p>
                        <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest mt-1">La transacción ha sido registrada exitosamente.</p>
                    </div>
                </div>
                @if(session('sale_id'))
                    <a href="{{ route('admin.sales.invoice', session('sale_id')) }}" 
                       target="_blank"
                       class="bg-gold text-stone-900 px-8 py-3 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-white transition-all shadow-xl flex items-center gap-3 group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        Descargar Factura PDF
                    </a>
                @endif
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 bg-red-50 border-l-4 border-red-600 p-4">
                <p class="text-xs font-black uppercase tracking-widest text-red-800">{{ session('error') }}</p>
            </div>
        @endif

        <div class="mb-10">
            <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
                <div class="flex-1">
                    <h3 class="text-xl font-black text-stone-900 tracking-[0.2em] uppercase mb-1">Gestión de Reservas</h3>
                    <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest">Control absoluto de la agenda</p>
                </div>
                <button @click="openModal()" class="bg-stone-900 text-white px-8 py-3 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-lg active:scale-95 border border-stone-900">Nueva Cita</button>
            </div>

            <!-- Filtros -->
            <form action="{{ route('admin.appointments') }}" method="GET" class="bg-stone-50 p-6 border border-stone-100 flex flex-wrap gap-4 items-end" x-data="{ dateFilter: '{{ request('date_filter', 'all') }}' }">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Rango de Fecha</label>
                    <select name="date_filter" x-model="dateFilter" class="w-full bg-white border border-stone-200 text-stone-900 text-xs font-bold uppercase tracking-widest focus:border-gold outline-none py-2.5 px-4 transition-colors">
                        <option value="all">Todo el historial</option>
                        <option value="today">Citas de Hoy</option>
                        <option value="week">Esta Semana</option>
                        <option value="month">Este Mes</option>
                        <option value="custom">Fecha Específica...</option>
                    </select>
                </div>

                <div class="flex-1 min-w-[200px]" x-show="dateFilter === 'custom'" x-transition>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Seleccionar Fecha</label>
                    <input type="date" name="custom_date" value="{{ request('custom_date') }}" class="w-full bg-white border border-stone-200 text-stone-900 text-xs font-bold py-2.5 px-4 focus:border-gold outline-none">
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Filtrar por Profesional</label>
                    <select name="professional_id" class="w-full bg-white border border-stone-200 text-stone-900 text-xs font-bold uppercase tracking-widest focus:border-gold outline-none py-2.5 px-4">
                        <option value="all">Todos los barberos</option>
                        @foreach($professionals as $pro)
                            <option value="{{ $pro->id }}" {{ request('professional_id') == $pro->id ? 'selected' : '' }}>{{ $pro->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex-1 min-w-[200px]">
                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Estado</label>
                    <select name="status_filter" class="w-full bg-white border border-stone-200 text-stone-900 text-xs font-bold uppercase tracking-widest focus:border-gold outline-none py-2.5 px-4">
                        <option value="all">Todos los estados</option>
                        <option value="Agendada" {{ request('status_filter') === 'Agendada' ? 'selected' : '' }}>Agendada</option>
                        <option value="Confirmada" {{ request('status_filter') === 'Confirmada' ? 'selected' : '' }}>Confirmada</option>
                        <option value="Completada" {{ request('status_filter') === 'Completada' ? 'selected' : '' }}>Completada</option>
                        <option value="Cancelada" {{ request('status_filter') === 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-stone-900 text-white px-8 py-2.5 text-[10px] font-black uppercase tracking-widest hover:bg-gold hover:text-stone-900 transition-all active:scale-95 border border-stone-900">Buscar</button>
                    <a href="{{ route('admin.appointments') }}" class="bg-stone-200 text-stone-900 px-6 py-2.5 text-[10px] font-black uppercase tracking-widest hover:bg-stone-300 transition-all flex items-center justify-center">Limpiar</a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto overflow-y-visible">
            <table class="w-full text-left border-separate border-spacing-y-2">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">
                        <th class="px-6 py-4">Cliente / Contacto</th>
                        <th class="px-6 py-4">Profesional</th>
                        <th class="px-6 py-4">Servicio</th>
                        <th class="px-6 py-4 text-center">Fecha y Hora</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y-0">
                    @forelse($appointments as $appointment)
                    <tr class="group hover:bg-stone-50 transition border border-stone-100 shadow-sm">
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-l border-stone-100 rounded-l-none">
                            <p class="text-[11px] font-black text-stone-900 uppercase tracking-widest leading-normal mb-0.5">{{ $appointment->client_name }}</p>
                            <p class="text-[9px] text-stone-400 font-bold tracking-widest">{{ $appointment->client_phone }}</p>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <span class="text-[10px] font-black text-stone-900 uppercase tracking-widest">{{ $appointment->professional->name }}</span>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <span class="text-[10px] font-black text-stone-400 uppercase tracking-widest">{{ $appointment->service->name }}</span>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100 text-center">
                            <p class="text-[10px] font-black text-stone-900 tracking-widest uppercase mb-0.5">{{ $appointment->scheduled_at->format('d M, Y') }}</p>
                            <p class="text-xs font-black text-gold tracking-widest">{{ $appointment->scheduled_at->format('H:i') }}</p>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <span class="px-3 py-1 text-[8px] font-black uppercase tracking-widest rounded-none border shadow-sm
                                {{ $appointment->status === 'Agendada' ? 'bg-amber-50 text-amber-600 border-amber-100' : '' }}
                                {{ $appointment->status === 'Confirmada' ? 'bg-blue-50 text-blue-600 border-blue-100' : '' }}
                                {{ $appointment->status === 'Completada' ? 'bg-green-50 text-green-600 border-green-100' : '' }}
                                {{ $appointment->status === 'Cancelada' ? 'bg-red-50 text-red-600 border-red-100' : '' }}">
                                {{ $appointment->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-r border-stone-100 text-right rounded-r-none">
                            <button @click="openActions({{ json_encode($appointment) }})" class="bg-stone-900 text-white px-5 py-2 text-[9px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-sm">
                                Acciones
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-16 text-center text-[10px] font-black uppercase tracking-widest text-stone-300 italic">No se encontraron citas.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-12 flex justify-center">
            {{ $appointments->links() }}
        </div>
    </div>

    <!-- Modal Nueva Cita -->
    <template x-teleport="body">
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-md"
             style="display: none;">
            
            <div class="bg-white w-full max-w-2xl shadow-2xl border border-stone-200 overflow-hidden" @click.away="open = false">
                <!-- Header -->
                <div class="bg-stone-900 px-8 py-6 flex justify-between items-center text-white">
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-[0.4em] text-gold">Nueva Cita Manual</h4>
                        <p class="text-[9px] text-stone-400 font-bold mt-1 uppercase tracking-widest">Registro directo desde recepción</p>
                    </div>
                    <button @click="open = false" class="text-stone-500 hover:text-white transition-colors p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-8">
                    <form action="{{ route('admin.appointments.store') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <!-- Datos del Cliente -->
                            <div class="space-y-6">
                                <h5 class="text-[9px] font-black uppercase tracking-[0.3em] text-stone-900 border-b border-gold/40 pb-2">Información del Cliente</h5>
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Nombre Completo</label>
                                    <input type="text" name="client_name" x-model="appointment.client_name" value="{{ old('client_name') }}" required class="w-full bg-stone-50 border border-stone-100 px-4 py-3.5 text-xs font-bold text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                    @error('client_name') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">WhatsApp / Celular</label>
                                    <div class="flex items-center gap-2 bg-stone-50 border border-stone-100 px-3 py-1 focus-within:border-gold transition-colors" x-data="{ openPrefix: false, country: { code: '+57', flag: '🇨🇴' } }">
                                        <div class="relative">
                                            <button type="button" @click="openPrefix = !openPrefix" class="flex items-center gap-1 px-2 py-2 bg-white border border-stone-200 rounded-none hover:border-gold transition-colors">
                                                <span class="text-xs" x-text="country.flag"></span>
                                                <span class="text-[10px] font-black text-stone-900" x-text="country.code"></span>
                                                <svg class="w-2.5 h-2.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </button>
                                            <div x-show="openPrefix" @click.away="openPrefix = false" class="absolute top-full left-0 mt-1 bg-white border border-stone-200 shadow-xl z-[150] w-48 max-h-60 overflow-y-auto">
                                                <template x-for="c in [
                                                    { name: 'Colombia', code: '+57', flag: '🇨🇴' },
                                                    { name: 'Venezuela', code: '+58', flag: '🇻🇪' },
                                                    { name: 'Panamá', code: '+507', flag: '🇵🇦' },
                                                    { name: 'Ecuador', code: '+593', flag: '🇪🇨' },
                                                    { name: 'Perú', code: '+51', flag: '🇵🇪' },
                                                    { name: 'México', code: '+52', flag: '🇲🇽' },
                                                    { name: 'España', code: '+34', flag: '🇪🇸' },
                                                    { name: 'USA', code: '+1', flag: '🇺🇸' }
                                                ]">
                                                    <div @click="country = c; openPrefix = false" class="px-4 py-2 hover:bg-stone-50 cursor-pointer border-b border-stone-50 last:border-0 flex items-center justify-between">
                                                        <div class="flex items-center gap-2">
                                                            <span x-text="c.flag"></span>
                                                            <span class="text-[9px] font-black uppercase text-stone-600" x-text="c.name"></span>
                                                        </div>
                                                        <span class="text-[9px] font-black text-gold" x-text="c.code"></span>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                        <input type="hidden" name="phone_prefix" :value="country.code">
                                        <input type="tel" name="client_phone" x-model="appointment.client_phone" value="{{ old('client_phone') }}" pattern="[0-9]{7,15}" required class="flex-1 bg-transparent border-none py-2.5 text-xs font-bold text-stone-900 focus:ring-0 placeholder:text-stone-300" placeholder="300 123 4567">
                                    </div>
                                    @error('client_phone') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Correo (Opcional)</label>
                                    <input type="email" name="client_email" x-model="appointment.client_email" class="w-full bg-stone-50 border border-stone-100 px-4 py-3.5 text-xs font-bold text-stone-900 focus:outline-none focus:border-gold transition lowercase">
                                </div>
                            </div>

                            <!-- Datos de la Cita -->
                            <div class="space-y-6">
                                <h5 class="text-[9px] font-black uppercase tracking-[0.3em] text-stone-900 border-b border-gold/40 pb-2">Detalles del Servicio</h5>
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Servicio</label>
                                    <select name="service_id" x-model="appointment.service_id" required class="w-full bg-stone-50 border border-stone-100 px-4 py-3.5 text-xs font-bold text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                        <option value="">Seleccionar Servicio</option>
                                        @foreach($allServices as $s)
                                            <option value="{{ $s->id }}">{{ $s->name }} - ${{ number_format($s->price, 0) }}</option>
                                        @endforeach
                                    </select>
                                    @error('service_id') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Barbero Responsable</label>
                                    <select name="professional_id" x-model="appointment.professional_id" required class="w-full bg-stone-50 border border-stone-100 px-4 py-3.5 text-xs font-bold text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                        <option value="">Seleccionar Barbero</option>
                                        @foreach($professionals as $p)
                                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('professional_id') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Fecha</label>
                                        <input type="date" name="scheduled_at_date" x-model="appointment.scheduled_at_date" value="{{ old('scheduled_at_date') }}" min="{{ date('Y-m-d') }}" required class="w-full bg-stone-50 border border-stone-100 px-4 py-3.5 text-xs font-bold text-stone-900 focus:outline-none focus:border-gold transition">
                                        @error('scheduled_at_date') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Hora</label>
                                        <input type="time" name="scheduled_at_time" x-model="appointment.scheduled_at_time" required class="w-full bg-stone-50 border border-stone-100 px-4 py-3.5 text-xs font-bold text-stone-900 focus:outline-none focus:border-gold transition">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4 pt-8 border-t border-stone-100">
                            <button type="button" @click="open = false" class="flex-1 border border-stone-200 py-4 text-[10px] font-black uppercase tracking-widest text-stone-900 hover:bg-stone-50 transition">Descartar</button>
                            <button type="submit" class="flex-1 bg-stone-900 text-white py-4 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-xl shadow-stone-950/20 active:scale-95 border border-stone-900">Confirmar Reserva</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>

    <!-- Modal de Acciones -->
    <template x-teleport="body">
        <div x-show="actionsModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-md"
             style="display: none;">
            
            <div class="bg-white w-full max-w-md shadow-2xl border border-stone-200 overflow-hidden" @click.away="actionsModal = false">
                <div class="bg-stone-900 px-8 py-6 flex justify-between items-center text-white border-b border-gold/20">
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-[0.4em] text-gold">Gestión de Cita</h4>
                        <p class="text-[9px] text-stone-400 font-bold mt-1 uppercase tracking-widest" x-text="actionsAppointment?.client_name"></p>
                    </div>
                    <button @click="actionsModal = false" class="text-stone-500 hover:text-white transition-colors p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-0">
                    <template x-if="actionsAppointment">
                        <div class="divide-y divide-stone-100">
                            <!-- Info Bar -->
                            <div class="bg-stone-50 p-6 flex justify-between items-center">
                                <div class="space-y-1">
                                    <p class="text-[11px] font-black text-stone-900 uppercase tracking-widest" x-text="actionsAppointment.service?.name"></p>
                                    <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest" x-text="actionsAppointment.professional?.name"></p>
                                </div>
                                <span class="px-3 py-1 text-[8px] font-black uppercase tracking-widest border border-stone-200"
                                      :class="{
                                          'bg-gold text-stone-900 border-gold/20': actionsAppointment.status === 'Agendada',
                                          'bg-stone-900 text-white': actionsAppointment.status !== 'Agendada'
                                      }"
                                      x-text="actionsAppointment.status"></span>
                            </div>
                            <!-- Separador dorado -->
                            <div style="height: 2px; background: linear-gradient(to right, #D4AF37, transparent);"></div>

                            <div class="p-6 space-y-3">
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

                                <!-- COMPLETADA: mensaje dorado -->
                                <template x-if="actionsAppointment.status === 'Completada'">
                                    <div class="space-y-4">
                                        <div class="p-5 flex items-center gap-4" style="background:#D4AF3715; border-left: 4px solid #D4AF37">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 shrink-0" style="color:#D4AF37" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <div>
                                                <p class="text-[10px] font-black uppercase tracking-widest" style="color:#111">Servicio Completado y Cobrado</p>
                                                <p class="text-[9px] font-bold mt-0.5 text-stone-500">Gestión de facturación disponible debajo.</p>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">
                                            <!-- Ver Factura -->
                                            <template x-if="actionsAppointment.sale">
                                                <a :href="'/admin/sales/' + actionsAppointment.sale.id + '/invoice'" 
                                                   target="_blank"
                                                   class="flex items-center justify-center gap-2 py-3 bg-stone-900 text-gold text-[9px] font-black uppercase tracking-widest hover:bg-stone-800 transition-all border border-stone-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                                    </svg>
                                                    Ver Factura
                                                </a>
                                            </template>

                                            <!-- WhatsApp -->
                                            <template x-if="actionsAppointment.sale">
                                                <a :href="'https://wa.me/' + actionsAppointment.client_phone.replace(/\D/g, '') + '?text=' + encodeURIComponent('Hola ' + actionsAppointment.client_name + ', aquí tienes tu factura de Barbería Oswal: ' + window.location.origin + '/admin/sales/' + actionsAppointment.sale.id + '/invoice')"
                                                   target="_blank"
                                                   class="flex items-center justify-center gap-2 py-3 bg-[#25D366] text-white text-[9px] font-black uppercase tracking-widest hover:bg-[#128C7E] transition-all border border-[#25D366]">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12.031 6.172c-2.32 0-4.208 1.888-4.208 4.208 0 .744.192 1.44.536 2.048l-.568 2.08 2.128-.56c.592.32 1.256.512 1.96.512 2.32 0 4.208-1.888 4.208-4.208s-1.888-4.208-4.208-4.208zm2.424 5.968c-.104.288-.608.528-.84.56-.232.032-.464.048-.68-.008-.16-.048-.368-.12-.664-.248-1.248-.528-2.048-1.8-2.112-1.888-.064-.088-.52-.696-.52-1.328s.328-.936.448-1.064c.12-.128.256-.16.344-.16.088 0 .176 0 .256.008.088.008.2.032.304.28.112.28.384.936.416 1.008.032.072.056.152 0 .256-.056.112-.088.176-.176.28-.088.104-.184.232-.264.312-.088.088-.184.184-.08.36.104.184.456.752.976 1.216.672.6 1.232.784 1.408.872.176.088.28.072.384-.048l.336-.504c.08-.112.168-.112.28-.056.112.056.712.336.832.392.12.056.2.088.232.144.032.056.032.32-.072.608z"/>
                                                    </svg>
                                                    WhatsApp
                                                </a>
                                            </template>
                                        </div>

                                        <!-- Editar (Re-abrir cobro) -->
                                        <button @click="openComplete(actionsAppointment)" 
                                                class="w-full py-4 bg-white text-stone-900 border border-stone-200 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-stone-50 transition-all flex items-center justify-center gap-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Editar Registro de Servicio
                                        </button>
                                    </div>
                                </template>

                                <!-- ACTIVA: Completar (dorado), Reprogramar (negro+dorado), Cancelar (rojo) -->
                                <template x-if="actionsAppointment.status !== 'Cancelada' && actionsAppointment.status !== 'Completada'">
                                    <div class="space-y-3">
                                        <!-- Completar → dorado sobre negro -->
                                        <button @click="openComplete(actionsAppointment)" class="w-full py-4 text-[10px] font-black uppercase tracking-[0.3em] active:scale-95 transition-all shadow-lg flex items-center justify-center gap-3" style="background:#D4AF37; color:#111" onmouseenter="this.style.background='#b8962e'" onmouseleave="this.style.background='#D4AF37'">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Completar Servicio
                                        </button>
                                        <!-- Reprogramar → negro + borde dorado -->
                                        <button @click="openReschedule(actionsAppointment)" class="w-full py-4 text-[10px] font-black uppercase tracking-[0.3em] active:scale-95 transition-all flex items-center justify-center gap-3 border-2" style="background:#111; color:#D4AF37; border-color:#D4AF37" onmouseenter="this.style.background='#1f1f1f'" onmouseleave="this.style.background='#111'">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            Reprogramar Cita
                                        </button>
                                        <!-- Cancelar → rojo oscuro -->
                                        <form :action="'/admin/appointments/' + actionsAppointment.id + '/cancel'" method="POST" onsubmit="return confirm('¿Cancelar esta cita?')">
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
                            </div>
                        </div>
                    </template>



    <!-- Modal de Completar Cita (Cierre de Venta) -->
    <template x-teleport="body">
        <div x-show="completeModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-md"
             style="display: none;">
            
            <div class="bg-white w-full max-w-2xl shadow-2xl border border-stone-200 overflow-hidden" @click.away="completeModal = false">
                <!-- Header -->
                <div class="bg-stone-900 px-8 py-6 flex justify-between items-center text-white">
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-[0.4em] text-gold">Finalizar Servicio</h4>
                        <p class="text-[9px] text-stone-400 font-bold mt-1 uppercase tracking-widest" x-text="'Cliente: ' + completeAppointmentData?.client_name"></p>
                    </div>
                    <button @click="completeModal = false" class="text-stone-500 hover:text-white transition-colors p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-8">
                    <form x-ref="completeForm" :action="'/admin/appointments/' + completeAppointmentData?.id + '/complete'" method="POST" class="space-y-8">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <!-- Columna Izquierda: Resumen y Pago -->
                            <div class="space-y-8">
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-4">Detalle del Servicio</label>
                                    <div class="bg-stone-50 border border-stone-100 p-5 rounded-none">
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="text-[11px] font-black text-stone-900 uppercase tracking-widest" x-text="completeAppointmentData?.service?.name"></span>
                                            <span class="text-[11px] font-black text-stone-900 tracking-tighter" x-text="'$' + (completeAppointmentData?.service?.price || 0)"></span>
                                        </div>
                                        <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest" x-text="'Profesional: ' + completeAppointmentData?.professional?.name"></p>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-4">Método de Pago</label>
                                    <div class="grid grid-cols-3 gap-3">
                                        <label class="cursor-pointer group">
                                            <input type="radio" name="payment_method" value="cash" x-model="payment_method" checked class="hidden peer">
                                            <div class="border border-stone-100 bg-stone-50 p-3 text-center transition-all peer-checked:bg-stone-900 peer-checked:text-gold peer-checked:border-stone-900 group-hover:border-stone-200">
                                                <span class="text-[10px] font-black uppercase tracking-widest">Efectivo</span>
                                            </div>
                                        </label>
                                        <label class="cursor-pointer group">
                                            <input type="radio" name="payment_method" value="card" x-model="payment_method" class="hidden peer">
                                            <div class="border border-stone-100 bg-stone-50 p-3 text-center transition-all peer-checked:bg-stone-900 peer-checked:text-gold peer-checked:border-stone-900 group-hover:border-stone-200">
                                                <span class="text-[10px] font-black uppercase tracking-widest">Tarjeta</span>
                                            </div>
                                        </label>
                                        <label class="cursor-pointer group">
                                            <input type="radio" name="payment_method" value="hybrid" x-model="payment_method" class="hidden peer">
                                            <div class="border border-stone-100 bg-stone-50 p-3 text-center transition-all peer-checked:bg-stone-900 peer-checked:text-gold peer-checked:border-stone-900 group-hover:border-stone-200">
                                                <span class="text-[10px] font-black uppercase tracking-widest">Híbrido</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Desglose Híbrido -->
                                <div x-show="payment_method === 'hybrid'" x-transition class="space-y-4 bg-gold/5 p-4 border border-gold/10">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="space-y-2">
                                            <label class="text-[9px] font-black uppercase tracking-widest text-stone-400">Monto Efectivo</label>
                                            <input type="number" name="cash_amount" x-model.number="cash_amount" min="0" step="0.01"
                                                   class="w-full bg-white border border-stone-200 p-3 text-xs font-black outline-none focus:border-gold"
                                                   placeholder="0.00">
                                            @error('cash_amount') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-[9px] font-black uppercase tracking-widest text-stone-400">Monto Cuenta</label>
                                            <input type="number" name="account_amount" x-model.number="account_amount" min="0" step="0.01"
                                                   class="w-full bg-white border border-stone-200 p-3 text-xs font-black outline-none focus:border-gold"
                                                   placeholder="0.00">
                                            @error('account_amount') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <p class="text-[9px] font-bold text-stone-500 uppercase">Suma: <span :class="(cash_amount + account_amount) === completeTotal ? 'text-green-600' : 'text-red-600'" x-text="'$' + (cash_amount + account_amount)"></span></p>
                                        <p class="text-[9px] font-bold text-stone-500 uppercase">Faltan: <span x-text="'$' + (completeTotal - (cash_amount + account_amount))"></span></p>
                                    </div>
                                    <template x-if="(cash_amount + account_amount) !== completeTotal">
                                        <p class="text-[8px] text-red-600 font-black uppercase tracking-tighter italic">La suma debe coincidir con el total para proceder.</p>
                                    </template>
                                </div>

                                <div class="pt-6 border-t border-stone-100">
                                    <div class="flex justify-between items-end">
                                        <span class="text-[12px] font-black uppercase tracking-[0.2em] text-stone-900">Total a Cobrar</span>
                                        <span class="text-2xl font-black text-stone-900 tracking-tighter" x-text="'$' + completeTotal"></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Columna Derecha: Productos -->
                            <div class="space-y-6">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Ventas Adicionales</label>
                                
                                <div class="relative">
                                    <select class="w-full bg-stone-50 border border-stone-100 p-4 text-[10px] font-black uppercase tracking-widest outline-none focus:border-gold transition-all"
                                            @change="const p = JSON.parse($event.target.value); addProduct(p); $event.target.value = ''">
                                        <option value="">+ Añadir Producto</option>
                                        @foreach($products as $prod)
                                            <option value="{{ json_encode(['id' => $prod->id, 'name' => $prod->name, 'price' => $prod->price]) }}">
                                                {{ $prod->name }} - ${{ number_format($prod->price, 0) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Lista de Productos Seleccionados -->
                                <div class="space-y-2 max-h-[220px] overflow-y-auto pr-2 custom-scrollbar">
                                    <template x-for="(p, index) in selectedProducts" :key="index">
                                        <div class="flex justify-between items-center bg-stone-50 border border-stone-100 p-3">
                                            <div class="flex-1">
                                                <p class="text-[10px] font-black text-stone-900 uppercase tracking-widest" x-text="p.name"></p>
                                                <p class="text-[9px] text-stone-400 font-bold" x-text="'$' + p.price + ' c/u'"></p>
                                            </div>
                                            <div class="flex items-center gap-4">
                                                <div class="flex items-center gap-2">
                                                    <input type="hidden" :name="'products['+index+'][id]'" :value="p.id">
                                                    <input type="number" :name="'products['+index+'][quantity]'" x-model="p.quantity" min="1" class="w-12 bg-white border border-stone-200 text-center text-[10px] font-black py-1">
                                                </div>
                                                <button type="button" @click="removeProduct(index)" class="text-stone-300 hover:text-red-500 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="selectedProducts.length === 0">
                                        <p class="text-[9px] text-stone-300 font-bold uppercase tracking-widest text-center py-8 italic border border-dashed border-stone-100">Sin productos adicionales</p>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4 pt-8">
                            <button type="button" @click="completeModal = false" class="flex-1 py-4 border border-stone-200 text-[10px] font-black uppercase tracking-widest text-stone-900 hover:bg-stone-50 transition-all">Cancelar</button>
                             <button type="submit" 
                                    :disabled="payment_method === 'hybrid' && (cash_amount + account_amount) !== completeTotal"
                                    :class="(payment_method === 'hybrid' && (cash_amount + account_amount) !== completeTotal) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gold hover:text-stone-900'"
                                    class="flex-[2] bg-stone-900 text-white py-4 text-[11px] font-black uppercase tracking-[0.3em] transition-all shadow-2xl active:scale-95 border border-stone-900">Procesar Pago y Finalizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <!-- Modal Reprogramar -->
    <template x-teleport="body">
        <div x-show="rescheduleModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-md"
             style="display: none;">
            
            <div class="bg-white w-full max-w-lg shadow-2xl border border-stone-200 overflow-hidden" @click.away="rescheduleModal = false">
                <div class="flex items-center justify-between px-8 py-6 border-b border-stone-100">
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-[0.4em] text-stone-900">Reprogramar Cita</h4>
                        <p class="text-[9px] text-stone-400 font-bold mt-0.5 uppercase tracking-widest" x-text="rescheduleAppointment?.client_name"></p>
                    </div>
                    <button @click="rescheduleModal = false" class="text-stone-300 hover:text-stone-900 transition-colors p-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="p-8">
                    <template x-if="rescheduleAppointment">
                        <form :action="'/admin/appointments/' + rescheduleAppointment.id + '/reschedule'" method="POST" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400">Nueva Fecha</label>
                                    <input type="date" name="new_date" required min="{{ date('Y-m-d') }}" class="w-full bg-stone-50 border border-stone-100 p-4 text-[11px] font-bold text-stone-900 focus:border-gold outline-none transition-all">
                                    @error('new_date') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400">Nueva Hora</label>
                                    <input type="time" name="new_time" required class="w-full bg-stone-50 border border-stone-100 p-4 text-[11px] font-bold text-stone-900 focus:border-gold outline-none transition-all">
                                </div>
                            </div>
                            <div class="bg-amber-50 border-l-2 border-amber-400 p-4">
                                <p class="text-[9px] text-amber-700 font-bold leading-relaxed">
                                    <span class="font-black uppercase tracking-widest">Aviso:</span> Al reprogramar, la cita volverá al estado <span class="uppercase">Agendada</span>.
                                </p>
                            </div>
                            <button type="submit" class="w-full bg-stone-900 text-white py-4 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-gold hover:text-stone-900 transition-all shadow-xl">Confirmar Reprogramación</button>
                        </form>
                    </template>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection
