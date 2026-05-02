@extends('layouts.admin')

@section('content')
<div x-data="{ 
    open: false, 
    editMode: false, 
    service: { id: '', name: '', description: '', price: 0, duration_minutes: 30, service_category_id: '' },
    init() {
        if (@json($errors->any())) {
            this.open = true;
            this.editMode = @json(old('_method') === 'PUT');
        }
    },
    openModal(data = null) {
        if (data) {
            this.editMode = true;
            this.service = { 
                id: data.id, 
                name: data.name, 
                description: data.description || '', 
                price: data.price, 
                duration_minutes: data.duration_minutes,
                service_category_id: data.service_category_id
            };
        } else {
            this.editMode = false;
            this.service = { id: '', name: '', description: '', price: 30, duration_minutes: 30, service_category_id: '' };
        }
        this.open = true;
    }
}">
    <div class="bg-white border border-stone-200 shadow-sm rounded-none p-8">
        <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center mb-10 gap-8">
            <div class="flex-1">
                <h3 class="text-xl font-black text-stone-900 tracking-[0.2em] uppercase mb-1">Catálogo de Servicios</h3>
                <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest">Habilitados para reserva pública</p>
            </div>

            <!-- Filtros y Acciones -->
            <div class="flex flex-wrap items-center gap-4 w-full xl:w-auto">
                <form action="{{ route('admin.services') }}" method="GET" class="flex flex-1 md:flex-none items-center">
                    <select name="category_id" class="flex-1 md:flex-none border border-stone-200 px-4 py-3 text-[10px] uppercase focus:border-gold outline-none tracking-widest font-black bg-stone-50 transition-colors">
                        <option value="">Todas las Categorías</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-stone-200 text-stone-900 px-4 py-3 text-[10px] font-black uppercase tracking-widest hover:bg-stone-300 transition border border-stone-200">Filtrar</button>
                </form>
                <a href="{{ route('admin.categories') }}?tab=services" class="bg-white text-stone-900 border border-stone-200 px-6 py-3.5 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-stone-50 transition-all shadow-sm flex items-center">Gestionar Categorías</a>
                <button @click="openModal()" class="flex-1 md:flex-none bg-stone-900 text-white px-8 py-3.5 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-xl active:scale-95 border border-stone-900">
                    + Nuevo Servicio
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-2">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">
                        <th class="px-6 py-4">Servicio</th>
                        <th class="px-6 py-4">Categoría</th>
                        <th class="px-6 py-4 text-center">Inversión</th>
                        <th class="px-6 py-4 text-center">Tiempo</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y-0">
                    @foreach($services as $item)
                    <tr class="group border border-stone-100 shadow-sm hover:shadow-md transition-all">
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-l border-stone-100">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-stone-50 flex-shrink-0 overflow-hidden border border-stone-100 shadow-inner group-hover:scale-105 transition-transform">
                                    @if($item->image_path)
                                        <img src="{{ asset('storage/' . $item->image_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-stone-200 text-[10px] bg-stone-50">📷</div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-[11px] font-black text-stone-900 uppercase tracking-widest leading-normal mb-0.5">{{ $item->name }}</h4>
                                    <p class="text-[9px] text-stone-400 font-bold italic line-clamp-1 max-w-[250px]">{{ $item->description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <span class="text-[8px] bg-gold text-stone-900 px-3 py-1 font-black uppercase tracking-widest border border-gold/20 shadow-sm">{{ $item->category_rel->name ?? $item->category }}</span>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100 text-center">
                            <p class="text-sm font-black text-stone-900 tracking-tighter">${{ number_format($item->price, 0) }}</p>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100 text-center">
                            <p class="text-[10px] font-black text-gold tracking-widest">{{ $item->duration_minutes }} MIN</p>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-r border-stone-100 text-right">
                            <div class="flex justify-end gap-3">
                                <button @click="openModal({{ json_encode($item) }})" class="text-[9px] font-black uppercase tracking-[0.2em] bg-stone-200 text-stone-900 hover:bg-gold hover:text-stone-900 px-6 py-2.5 transition active:scale-95 border border-stone-300">
                                    Editar Servicio
                                </button>
                                <form action="{{ route('admin.services.destroy', $item->id) }}" method="POST" onsubmit="return confirm('¿Eliminar permanentemente este servicio?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[9px] font-black uppercase tracking-[0.2em] bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-4 py-2.5 transition active:scale-95 border border-red-100">
                                        Borrar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @if($services->isEmpty())
            <div class="p-20 text-center border border-dashed border-stone-100">
                <p class="text-[10px] uppercase tracking-[0.3em] text-stone-300 font-black mb-2 italic">Catálogo de Servicios Vacío</p>
                <p class="text-[9px] text-stone-400 italic font-bold">Inicia el catálogo añadiendo tu primer servicio premium.</p>
            </div>
            @endif
        </div>

        <!-- Paginación -->
        <div class="mt-12 flex justify-center">
            {{ $services->links() }}
        </div>
    </div>

    <!-- Modal de Servicio -->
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
            
            <div class="bg-white w-full max-w-xl shadow-2xl border border-stone-200 overflow-hidden flex flex-col max-h-[90vh]" @click.away="open = false">
                <!-- Header -->
                <div class="bg-stone-900 px-8 py-6 flex justify-between items-center text-white border-b border-gold/20 flex-shrink-0">
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-[0.4em] text-gold" x-text="editMode ? 'Editar Servicio' : 'Nuevo Servicio'"></h4>
                        <p class="text-[9px] text-stone-400 font-bold mt-1 uppercase tracking-widest">Definición de Experiencia Oswal</p>
                    </div>
                    <button @click="open = false" class="text-stone-500 hover:text-white transition-colors p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-8 overflow-y-auto flex-1 custom-scrollbar">
                    <form :action="editMode ? '/admin/services/' + service.id : '/admin/services'" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Nombre del Servicio</label>
                                <input type="text" name="name" x-model="service.name" value="{{ old('name') }}" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                @error('name') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Categoría del Servicio</label>
                                <select name="service_category_id" x-model="service.service_category_id" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                    <option value="">Seleccionar Categoría</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('service_category_id') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Inversión ($)</label>
                                <input type="number" name="price" x-model="service.price" value="{{ old('price') }}" min="0" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition">
                                @error('price') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Duración (Minutos)</label>
                                <input type="number" name="duration_minutes" x-model="service.duration_minutes" value="{{ old('duration_minutes') }}" min="1" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition">
                                @error('duration_minutes') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Descripción del Servicio</label>
                                <textarea name="description" x-model="service.description" rows="3" class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest placeholder:text-stone-200" placeholder="Breve detalle de lo que incluye el servicio..."></textarea>
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Imagen Ilustrativa</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-stone-100 border-dashed hover:border-gold transition-colors group relative bg-stone-50/50">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-10 w-10 text-stone-200 group-hover:text-gold transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-xs text-stone-400">
                                            <label class="relative cursor-pointer rounded-md font-black text-stone-900 hover:text-gold transition-colors uppercase tracking-widest">
                                                <span>Subir Imagen</span>
                                                <input type="file" name="image" class="sr-only">
                                            </label>
                                        </div>
                                        <p class="text-[8px] text-stone-300 uppercase tracking-widest font-bold">PNG, JPG hasta 2MB</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4 pt-6 border-t border-stone-100">
                            <button type="button" @click="open = false" class="flex-1 border border-stone-200 py-4 text-[10px] font-black uppercase tracking-widest text-stone-900 hover:bg-stone-50 transition">Cancelar</button>
                            <button type="submit" class="flex-1 bg-stone-900 text-white py-4 text-[11px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-xl active:scale-95 border border-stone-900">Guardar Servicio</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection
