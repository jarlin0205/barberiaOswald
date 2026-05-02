@extends('layouts.admin')

@section('content')
<div x-data="{ 
    open: false, 
    editMode: false, 
    openPrefix: false,
    countryCode: '+57',
    countryFlag: '🇨🇴',
    pro: { id: '', name: '', email: '', phone: '', rating: 5, specialties_string: '' },
    init() {
        if (@json($errors->any())) {
            this.open = true;
            this.editMode = @json(old('_method') === 'PUT');
            // Re-poblar datos de old() si es necesario o dejar que el sistema lo maneje
        }
    },
    openModal(data = null) {
        if (data) {
            this.editMode = true;
            let phoneNumber = data.phone || '';
            this.countryCode = '+57';
            this.countryFlag = '🇨🇴';
            
            if (phoneNumber.startsWith('+')) {
                let parts = phoneNumber.split(' ');
                if (parts.length > 1) {
                    this.countryCode = parts[0];
                    phoneNumber = parts.slice(1).join(' ');
                    const countries = [
                        { name: 'Colombia', code: '+57', flag: '🇨🇴' },
                        { name: 'Venezuela', code: '+58', flag: '🇻🇪' },
                        { name: 'Panamá', code: '+507', flag: '🇵🇦' },
                        { name: 'Ecuador', code: '+593', flag: '🇪🇨' },
                        { name: 'Perú', code: '+51', flag: '🇵🇪' },
                        { name: 'México', code: '+52', flag: '🇲🇽' },
                        { name: 'España', code: '+34', flag: '🇪🇸' },
                        { name: 'USA', code: '+1', flag: '🇺🇸' }
                    ];
                    let found = countries.find(c => c.code === this.countryCode);
                    if (found) this.countryFlag = found.flag;
                }
            }

            this.pro = { 
                id: data.id, 
                name: data.name, 
                email: data.email, 
                phone: phoneNumber, 
                rating: data.rating,
                specialties_string: Array.isArray(data.specialties) ? data.specialties.join(', ') : ''
            };
        } else {
            this.editMode = false;
            this.countryCode = '+57';
            this.countryFlag = '🇨🇴';
            this.pro = { id: '', name: '', email: '', phone: '', rating: 5, specialties_string: '' };
        }
        this.open = true;
    }
}">
    <div class="bg-white border border-stone-200 shadow-sm rounded-none p-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-6">
            <div class="flex-1">
                <h3 class="text-xl font-black text-stone-900 tracking-[0.2em] uppercase mb-1">Maestros Barberos</h3>
                <p class="text-[9px] text-stone-400 font-bold uppercase tracking-widest">Gestión del equipo de expertos</p>
            </div>
            <button @click="openModal()" class="w-full md:w-auto bg-stone-900 text-white px-10 py-3.5 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-xl active:scale-95 border border-stone-900">
                + Nuevo Profesional
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-2">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-[0.3em] text-stone-400">
                        <th class="px-6 py-4">Barbero</th>
                        <th class="px-6 py-4">Contacto</th>
                        <th class="px-6 py-4">Especialidades</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y-0">
                    @foreach($professionals as $pro)
                    <tr class="group border border-stone-100 shadow-sm hover:shadow-md transition-all">
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-l border-stone-100">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-stone-100 rounded-full flex-shrink-0 overflow-hidden border-2 border-white shadow-sm transition-transform group-hover:scale-105">
                                    @if($pro->image_path)
                                        <img src="{{ asset('storage/' . $pro->image_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-gold text-stone-900 text-[11px] font-black uppercase tracking-tighter">{{ substr($pro->name, 0, 1) }}</div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-[11px] font-black text-stone-900 uppercase tracking-widest leading-normal mb-0.5">{{ $pro->name }}</h4>
                                    <span class="text-[8px] text-gold font-black uppercase tracking-[0.2em]">Staff Oswal</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <div class="flex flex-col gap-1">
                                <span class="text-[10px] font-black text-stone-900 tracking-wider">WA: {{ $pro->phone }}</span>
                                <span class="text-[9px] text-stone-400 font-bold tracking-widest lowercase">{{ $pro->email }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-stone-100">
                            <div class="flex flex-wrap gap-1">
                                @foreach($pro->specialties ?? [] as $spec)
                                <span class="bg-gold text-[7px] text-stone-900 font-black uppercase tracking-widest px-2 py-1 border border-gold/20 shadow-sm">
                                    {{ $spec }}
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 bg-white group-hover:bg-stone-50 transition border-y border-r border-stone-100 text-right">
                            <div class="flex justify-end gap-3">
                                <button @click="openModal({{ json_encode($pro) }})" class="text-[9px] font-black uppercase tracking-[0.2em] bg-stone-200 text-stone-900 hover:bg-gold hover:text-stone-900 px-6 py-2.5 transition active:scale-95 border border-stone-300">
                                    Editar Perfil
                                </button>
                                <form action="{{ route('admin.professionals.destroy', $pro->id) }}" method="POST" onsubmit="return confirm('¿Eliminar permanentemente a este profesional?')">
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
        </div>
    </div>

    <!-- Modal de Profesional -->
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
            
            <div class="bg-white w-full max-w-xl shadow-2xl border border-stone-200 overflow-hidden" @click.away="open = false">
                <!-- Header -->
                <div class="bg-stone-900 px-8 py-6 flex justify-between items-center text-white border-b border-gold/20">
                    <div>
                        <h4 class="text-xs font-black uppercase tracking-[0.4em] text-gold" x-text="editMode ? 'Editar Perfil' : 'Nuevo Profesional'"></h4>
                        <p class="text-[9px] text-stone-400 font-bold mt-1 uppercase tracking-widest">Maestro de la Barbería Premium</p>
                    </div>
                    <button @click="open = false" class="text-stone-500 hover:text-white transition-colors p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-8">
                    <form :action="editMode ? '/admin/professionals/' + pro.id : '/admin/professionals'" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Nombre Completo</label>
                                <input type="text" name="name" x-model="pro.name" value="{{ old('name') }}" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                                @error('name') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Email Profesional</label>
                                <input type="email" name="email" x-model="pro.email" value="{{ old('email') }}" required class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition lowercase tracking-widest">
                                @error('email') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">WhatsApp / Tel</label>
                                <div class="flex items-center gap-2 bg-stone-50 border border-stone-100 px-3 py-1 focus-within:border-gold transition-colors">
                                    <div class="relative">
                                        <button type="button" @click="openPrefix = !openPrefix" class="flex items-center gap-1 px-2 py-2 bg-white border border-stone-200 rounded-none hover:border-gold transition-colors">
                                            <span class="text-xs" x-text="countryFlag"></span>
                                            <span class="text-[10px] font-black text-stone-900" x-text="countryCode"></span>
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
                                                <div @click="countryCode = c.code; countryFlag = c.flag; openPrefix = false" class="px-4 py-2 hover:bg-stone-50 cursor-pointer border-b border-stone-50 last:border-0 flex items-center justify-between">
                                                    <div class="flex items-center gap-2">
                                                        <span x-text="c.flag"></span>
                                                        <span class="text-[9px] font-black uppercase text-stone-600" x-text="c.name"></span>
                                                    </div>
                                                    <span class="text-[9px] font-black text-gold" x-text="c.code"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <input type="hidden" name="phone_prefix" :value="countryCode">
                                    <input type="tel" name="phone" x-model="pro.phone" value="{{ old('phone') }}" pattern="[0-9]{7,15}" required class="flex-1 bg-transparent border-none py-3 text-xs font-black text-stone-900 focus:ring-0 placeholder:text-stone-300 transition uppercase tracking-widest" placeholder="300 123 4567">
                                </div>
                                @error('phone') <p class="text-red-600 text-[9px] font-bold uppercase mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Especialidades (Barba, Fade, Clásico...)</label>
                                <input type="text" name="specialties_string" x-model="pro.specialties_string" placeholder="Separadas por comas" class="w-full bg-stone-50 border border-stone-100 px-4 py-4 text-xs font-black text-stone-900 focus:outline-none focus:border-gold transition uppercase tracking-widest">
                            </div>

                            <div class="col-span-1 md:col-span-2">
                                <label class="block text-[10px] font-black uppercase tracking-widest text-stone-400 mb-2">Imagen de Perfil</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-stone-100 border-dashed hover:border-gold transition-colors group relative bg-stone-50/50">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-10 w-10 text-stone-200 group-hover:text-gold transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-xs text-stone-400">
                                            <label class="relative cursor-pointer rounded-md font-black text-stone-900 hover:text-gold transition-colors uppercase tracking-widest">
                                                <span>Seleccionar Foto</span>
                                                <input type="file" name="image" class="sr-only">
                                            </label>
                                        </div>
                                        <p class="text-[8px] text-stone-300 uppercase tracking-widest font-bold">Formato cuadrado recomendado</p>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="rating" x-model="pro.rating">
                        </div>

                        <div class="flex gap-4 pt-6 border-t border-stone-100">
                            <button type="button" @click="open = false" class="flex-1 border border-stone-200 py-4 text-[10px] font-black uppercase tracking-widest text-stone-900 hover:bg-stone-50 transition">Descartar</button>
                            <button type="submit" class="flex-1 bg-stone-900 text-white py-4 text-[11px] font-black uppercase tracking-[0.2em] hover:bg-gold hover:text-stone-900 transition-all shadow-xl active:scale-95 border border-stone-900">Guardar Profesional</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
@endsection
