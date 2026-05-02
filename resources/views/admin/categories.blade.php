@extends('layouts.admin')

@section('content')
<div x-data="{ 
    tab: new URLSearchParams(window.location.search).get('tab') || 'services',
    open: false, 
    editMode: false, 
    cat: { id: '', name: '', type: 'service' },
    openModal(data = null, type = 'service') {
        if (data) {
            this.editMode = true;
            this.cat = { id: data.id, name: data.name, type: type };
        } else {
            this.editMode = false;
            this.cat = { id: '', name: '', type: type };
        }
        this.open = true;
    }
}">
    <div class="bg-white border border-stone-200 shadow-sm rounded-none p-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
            <div>
                <h3 class="text-xl font-black text-stone-900 tracking-[0.2em] uppercase mb-1">Gestión de Categorías</h3>
                <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest">Organización de servicios y productos</p>
            </div>
            <div class="flex gap-4 w-full md:w-auto">
                <button @click="openModal(null, tab === 'services' ? 'service' : 'product')" class="w-full md:w-auto bg-stone-900 text-white px-8 py-3.5 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-xl active:scale-95 border border-stone-900">
                    <span x-text="tab === 'services' ? '+ Nueva Categoría de Servicio' : '+ Nueva Categoría de Producto'"></span>
                </button>
            </div>
        </div>

        <!-- TABS -->
        <div class="flex gap-10 border-b border-stone-100 mb-8 overflow-x-auto whitespace-nowrap">
            <button @click="tab = 'services'" class="pb-4 text-[10px] font-black uppercase tracking-[0.3em] transition-all relative" :class="tab === 'services' ? 'text-stone-900' : 'text-stone-300 hover:text-stone-500'">
                Servicios
                <div x-show="tab === 'services'" class="absolute bottom-0 left-0 w-full h-0.5 bg-gold"></div>
            </button>
            <button @click="tab = 'products'" class="pb-4 text-[10px] font-black uppercase tracking-[0.3em] transition-all relative" :class="tab === 'products' ? 'text-stone-900' : 'text-stone-300 hover:text-stone-500'">
                Productos
                <div x-show="tab === 'products'" class="absolute bottom-0 left-0 w-full h-0.5 bg-gold"></div>
            </button>
        </div>

        <!-- TAB SERVICIOS -->
        <div x-show="tab === 'services'" x-transition>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Nombre</th>
                            <th class="px-6 py-4">Slug</th>
                            <th class="px-6 py-4 text-center">Uso</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-0">
                        @foreach($serviceCategories as $category)
                        <tr class="group border border-stone-100 shadow-sm hover:shadow-md transition-all">
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-l border-stone-100">
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-widest">#{{ $category->id }}</span>
                            </td>
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                                <span class="text-[11px] font-black text-stone-900 uppercase tracking-widest">{{ $category->name }}</span>
                            </td>
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                                <span class="text-[9px] font-medium text-stone-500 tracking-wider italic">/servicios/{{ $category->slug }}</span>
                            </td>
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100 text-center">
                                <span class="bg-stone-50 text-stone-600 px-3 py-1 text-[8px] font-black border border-stone-100 uppercase tracking-widest">{{ $category->services_count }} Servicios</span>
                            </td>
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-r border-stone-100 text-right">
                                <div class="flex justify-end gap-6 items-center">
                                    <button @click="openModal({{ json_encode($category) }}, 'service')" class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-600 font-bold hover:text-gold transition">Editar</button>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('¿Seguro?')">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="type" value="service">
                                        <button type="submit" class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400 font-bold hover:text-red-600 transition">Borrar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB PRODUCTOS -->
        <div x-show="tab === 'products'" x-transition style="display: none;">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-2">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Nombre</th>
                            <th class="px-6 py-4">Slug</th>
                            <th class="px-6 py-4 text-center">Uso</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-0">
                        @foreach($productCategories as $category)
                        <tr class="group border border-stone-100 shadow-sm hover:shadow-md transition-all">
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-l border-stone-100">
                                <span class="text-[10px] font-black text-stone-400 uppercase tracking-widest">#{{ $category->id }}</span>
                            </td>
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                                <span class="text-[11px] font-black text-stone-900 uppercase tracking-widest">{{ $category->name }}</span>
                            </td>
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                                <span class="text-[9px] font-medium text-stone-500 tracking-wider italic">/productos/{{ $category->slug }}</span>
                            </td>
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100 text-center">
                                <span class="bg-stone-50 text-stone-600 px-3 py-1 text-[8px] font-black border border-stone-100 uppercase tracking-widest">{{ $category->products_count }} Productos</span>
                            </td>
                            <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-r border-stone-100 text-right">
                                <div class="flex justify-end gap-6 items-center">
                                    <button @click="openModal({{ json_encode($category) }}, 'product')" class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-600 font-bold hover:text-gold transition">Editar</button>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('¿Seguro?')">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="type" value="product">
                                        <button type="submit" class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-300 hover:text-red-500 transition">Borrar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal de Categoría -->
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
            
            <div class="bg-white w-full max-w-lg shadow-2xl border border-stone-200 overflow-hidden" @click.away="open = false">
                <!-- Header -->
                <div class="bg-stone-900 px-8 py-6 flex justify-between items-center text-white border-b border-gold/20">
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-[0.4em] text-gold" x-text="editMode ? 'Editar Categoría' : 'Nueva Categoría'"></h4>
                        <p class="text-[9px] text-stone-400 font-bold mt-1 uppercase tracking-widest" x-text="cat.type === 'service' ? 'Categoría de Servicios' : 'Categoría de Productos'"></p>
                    </div>
                    <button @click="open = false" class="text-stone-500 hover:text-white transition-colors p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-8">
                    <form :action="editMode ? '/admin/categories/' + cat.id : '/admin/categories'" method="POST" class="space-y-8">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>
                        <input type="hidden" name="type" :value="cat.type">
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Nombre de la Categoría</label>
                                <input type="text" name="name" x-model="cat.name" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest" :placeholder="cat.type === 'service' ? 'Ej: Barbería, Tintes...' : 'Ej: Pomadas, Shampoos...'">
                            </div>

                            <div class="bg-stone-50 border-l-2 border-gold p-4">
                                <p class="text-[9px] text-stone-600 font-bold leading-relaxed uppercase tracking-widest">
                                    <span class="text-stone-900 font-black">Nota:</span> El slug se generará automáticamente a partir del nombre para optimización SEO.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4 pt-4 border-t border-stone-100">
                            <button type="button" @click="open = false" class="flex-1 border border-stone-200 py-4 text-[10px] font-black uppercase tracking-widest text-stone-900 hover:bg-stone-50 transition">Cancelar</button>
                            <button type="submit" class="flex-1 bg-stone-900 text-white py-4 text-[11px] font-black uppercase tracking-widest hover:bg-gold hover:text-stone-900 transition-all shadow-xl active:scale-95 border border-stone-900">Guardar Categoría</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection
