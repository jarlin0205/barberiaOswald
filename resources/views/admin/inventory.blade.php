@extends('layouts.admin')

@section('content')
<div x-data="{ 
    open: false, 
    editMode: false, 
    product: { id: '', name: '', description: '', sku: '', price: '', purchase_price: '', stock: '', product_category_id: '' },
    init() {
        if (@json($errors->any())) {
            this.open = true;
            this.editMode = @json(old('_method') === 'PUT');
        }
    },
    openModal(data = null) {
        if (data) {
            this.editMode = true;
            this.product = { ...data };
        } else {
            this.editMode = false;
            this.product = { id: '', name: '', description: '', sku: '', price: '', purchase_price: '', stock: '', product_category_id: '' };
        }
        this.open = true;
    }
}">
    <div class="bg-white border border-stone-200 shadow-sm rounded-none p-8">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h3 class="text-xl font-black text-stone-900 tracking-[0.2em] uppercase mb-1">Inventario de Productos</h3>
                <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest">Gestión de stock y suministros</p>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('admin.categories') }}?tab=products" class="bg-stone-200 text-stone-900 border border-stone-300 px-6 py-3 text-[9px] font-black uppercase tracking-[0.2em] hover:bg-stone-300 transition-all shadow-sm flex items-center">Gestionar Categorías</a>
                <button @click="openModal()" class="bg-stone-900 text-white px-8 py-3 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-lg active:scale-95 border border-stone-900">Nuevo Producto</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-2">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">
                        <th class="px-6 py-4">Producto</th>
                        <th class="px-6 py-4">Categoría</th>
                        <th class="px-6 py-4">Precio Venta</th>
                        <th class="px-6 py-4">Precio Compra</th>
                        <th class="px-6 py-4">Margen</th>
                        <th class="px-6 py-4 text-center">Stock</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y-0">
                    @foreach($products as $prod)
                    <tr class="group hover:bg-stone-50 transition border border-stone-100 shadow-sm">
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-l border-stone-100 rounded-l-none">
                            <div class="flex items-center gap-4">
                                @if($prod->image_path)
                                <img src="{{ asset('storage/'.$prod->image_path) }}" class="w-10 h-10 border border-stone-200 object-cover">
                                @else
                                <div class="w-10 h-10 bg-stone-100 border border-stone-100 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                @endif
                                <div>
                                    <p class="text-[11px] font-black text-stone-900 uppercase tracking-widest">{{ $prod->name }}</p>
                                    <p class="text-[8px] font-bold text-stone-400 uppercase tracking-widest italic">{{ $prod->sku ?? 'SIN SKU' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <span class="text-[9px] font-black uppercase tracking-widest text-stone-400">{{ $prod->category_rel->name ?? $prod->category }}</span>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <span class="text-[11px] font-black text-stone-900 uppercase tracking-widest">${{ number_format($prod->price, 0) }}</span>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <span class="text-[11px] font-black text-stone-400 uppercase tracking-widest">${{ number_format($prod->purchase_price ?? 0, 0) }}</span>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            @php
                                $margin = $prod->price > 0 ? (($prod->price - ($prod->purchase_price ?? 0)) / $prod->price) * 100 : 0;
                                $profit = $prod->price - ($prod->purchase_price ?? 0);
                            @endphp
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black {{ $margin > 20 ? 'text-green-600' : 'text-amber-600' }} tracking-widest">{{ number_format($margin, 1) }}%</span>
                                <span class="text-[8px] font-bold text-stone-400 uppercase mt-0.5 tracking-tighter cursor-help" title="Ganancia neta por unidad">+${{ number_format($profit, 0) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100 text-center">
                            <span class="px-3 py-1 text-[8px] font-black uppercase tracking-widest border border-stone-200 {{ $prod->stock < 5 ? 'bg-red-50 text-red-600 border-red-100' : 'bg-stone-50 text-stone-600' }}">
                                {{ $prod->stock }} UNID.
                            </span>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-r border-stone-100 text-right rounded-r-none">
                            <div class="flex justify-end gap-6 items-center">
                                <button @click="openModal({{ json_encode($prod) }})" class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-600 hover:text-gold transition font-bold">Editar</button>
                                <form action="{{ route('admin.inventory.destroy', $prod) }}" method="POST" onsubmit="return confirm('¿Seguro?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[9px] font-black uppercase tracking-[0.2em] text-stone-400 hover:text-red-600 transition font-bold">Borrar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8 text-stone-400 text-[10px] font-bold uppercase tracking-widest">
            {{ $products->links() }}
        </div>
    </div>

    <!-- Modal de Producto -->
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
                        <h4 class="text-xs font-black uppercase tracking-[0.4em] text-gold" x-text="editMode ? 'Editar Producto' : 'Añadir Producto'"></h4>
                        <p class="text-[9px] text-stone-400 font-bold mt-1 uppercase tracking-widest">Catálogo de Venta e Insumos</p>
                    </div>
                    <button @click="open = false" class="text-stone-500 hover:text-white transition-colors p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-8 overflow-y-auto flex-1 custom-scrollbar">
                    <form :action="editMode ? '/admin/inventory/' + product.id : '/admin/inventory'" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>
                        
                        <div class="grid grid-cols-2 gap-6">
                            <div class="col-span-2">
                                <label class="block text-[9px] font-black uppercase tracking-widest text-stone-400 mb-2">Nombre del Producto</label>
                                <input type="text" name="name" x-model="product.name" value="{{ old('name') }}" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                @error('name') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>
                            
                            <div>
                                <label class="block text-[9px] font-black uppercase tracking-widest text-stone-400 mb-2">Categoría</label>
                                <select name="product_category_id" x-model="product.product_category_id" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                    <option value="">Seleccionar...</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('product_category_id') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[9px] font-black uppercase tracking-widest text-stone-400 mb-2">SKU / Código</label>
                                <input type="text" name="sku" x-model="product.sku" class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                            </div>

                            <div>
                                <label class="block text-[9px] font-black uppercase tracking-widest text-stone-400 mb-2">Precio de Venta</label>
                                <input type="number" step="0.01" name="price" x-model="product.price" value="{{ old('price') }}" min="0" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                @error('price') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[9px] font-black uppercase tracking-widest text-stone-400 mb-2">Precio de Compra (Inversión)</label>
                                <input type="number" step="0.01" name="purchase_price" x-model="product.purchase_price" class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                            </div>

                            <div>
                                <label class="block text-[9px] font-black uppercase tracking-widest text-stone-400 mb-2">Stock Inicial</label>
                                <input type="number" name="stock" x-model="product.stock" value="{{ old('stock') }}" min="0" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                @error('stock') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-2">
                                <label class="block text-[9px] font-black uppercase tracking-widest text-stone-400 mb-2">Imagen Representativa</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-stone-100 border-dashed hover:border-gold transition-colors group relative">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-10 w-10 text-stone-200 group-hover:text-gold transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-xs text-stone-400">
                                            <label class="relative cursor-pointer bg-white rounded-md font-black text-stone-900 hover:text-gold transition-colors uppercase tracking-widest">
                                                <span>Subir Archivo</span>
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
                            <button type="submit" class="flex-1 bg-stone-900 text-white py-4 text-[11px] font-black uppercase tracking-widest hover:bg-gold hover:text-stone-900 transition-all shadow-xl active:scale-95 border border-stone-900">Guardar Producto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection
