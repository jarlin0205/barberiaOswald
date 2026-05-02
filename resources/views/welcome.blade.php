<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>OSWAL — Barbería de Élite</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Cinzel:wght@400;600;700;900&family=Raleway:wght@200;300;400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --gold: #C9A84C;
            --gold-light: #E8C97A;
            --gold-dark: #8B6914;
            --gold-shine: #F5DFA0;
            --black: #0A0A0A;
            --black-soft: #111111;
            --black-card: #161616;
            --red: #8B1A1A;
            --white: #F8F5EE;
            --white-soft: #EDE9DF;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--black);
            color: var(--white);
            font-family: 'Raleway', sans-serif;
            font-weight: 300;
            overflow-x: hidden;
            cursor: none;
        }

        h1, h2, h3 { font-family: 'Cinzel', serif; }
        .font-serif-luxury { font-family: 'Cormorant Garamond', serif; }

        .cursor {
            position: fixed; width: 8px; height: 8px;
            background: var(--gold); border-radius: 50%;
            pointer-events: none; z-index: 9999;
            transform: translate(-50%, -50%);
            transition: transform 0.1s ease;
        }
        .cursor-ring {
            position: fixed; width: 36px; height: 36px;
            border: 1px solid rgba(201,168,76,0.5); border-radius: 50%;
            pointer-events: none; z-index: 9998;
            transform: translate(-50%, -50%);
            transition: transform 0.15s ease, width 0.3s ease, height 0.3s ease;
        }
        .cursor-ring.expand { width: 60px; height: 60px; border-color: var(--gold); }

        body::before {
            content: ''; position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 1000; opacity: 0.1;
        }

        .glass { background: rgba(10, 10, 10, 0.85); backdrop-filter: blur(12px); }
        
        .logo-highlight {
            mix-blend-mode: screen;
            filter: drop-shadow(0 0 10px rgba(201, 168, 76, 0.3));
            transition: all 0.4s ease;
        }
        .logo-highlight:hover { 
            filter: drop-shadow(0 0 20px rgba(201, 168, 76, 0.6));
            transform: scale(1.02);
        }
        .logo-watermark {
            opacity: 0.4;
            mix-blend-mode: screen;
            filter: brightness(0.8) contrast(1.2) drop-shadow(0 0 15px rgba(201, 168, 76, 0.4));
        }

        .btn-luxury {
            font-family: 'Raleway', sans-serif;
            font-size: 10px; font-weight: 500;
            letter-spacing: 0.4em; text-transform: uppercase;
            color: var(--black); background: var(--gold);
            padding: 18px 44px; border: none;
            position: relative; overflow: hidden;
            transition: all 0.4s ease;
            display: inline-block;
            cursor: none;
        }
        .btn-luxury::before {
            content: ''; position: absolute; inset: 0;
            background: var(--red); transform: scaleX(0); transform-origin: left;
            transition: transform 0.4s ease;
        }
        .btn-luxury span { position: relative; z-index: 1; }
        .btn-luxury:hover::before { transform: scaleX(1); }
        .btn-luxury:hover { color: var(--white); transform: translateY(-2px); box-shadow: 0 20px 40px rgba(201,168,76,0.3); }

        @keyframes crossfade { 0%, 45%, 100% { opacity: 1; } 50%, 95% { opacity: 0; } }
        @keyframes crossfadeNext { 0%, 45%, 100% { opacity: 0; } 50%, 95% { opacity: 1; } }
        .hero-slide-1 { animation: crossfade 12s infinite; }
        .hero-slide-2 { animation: crossfadeNext 12s infinite; }

        .marquee-strip { background: var(--red); padding: 14px 0; overflow: hidden; border-y: 1px solid rgba(201,168,76,0.2); }
        .marquee-track { display: flex; animation: marquee 25s linear infinite; white-space: nowrap; }
        .marquee-item { font-family: 'Cinzel', serif; font-size: 10px; font-weight: 600; letter-spacing: 0.3em; text-transform: uppercase; color: var(--white); padding: 0 40px; display: flex; align-items: center; }
        .marquee-item::after { content: '✦'; color: var(--gold-light); font-size: 8px; margin-left: 40px; }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }

        .reveal { opacity: 0; transform: translateY(40px); transition: 0.8s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.95);
            backdrop-filter: blur(15px); z-index: 100;
            display: none; align-items: center; justify-content: center;
            opacity: 0; transition: opacity 0.5s ease;
        }
        .modal-overlay.active { display: flex; opacity: 1; }
        .modal-content {
            background: #0d0d0d; border: 1px solid rgba(201,168,76,0.2);
            padding: 60px 40px; max-width: 800px; width: 100%;
            position: relative; transform: scale(0.9); transition: 0.5s ease;
            max-height: 90vh; overflow-y: auto;
            scrollbar-width: thin; scrollbar-color: var(--gold) #0d0d0d;
        }
        .modal-content::-webkit-scrollbar { width: 4px; }
        .modal-content::-webkit-scrollbar-track { background: #0d0d0d; }
        .modal-content::-webkit-scrollbar-thumb { background: var(--gold); }
        .modal-overlay.active .modal-content { transform: scale(1); }

        .btn-close-modal {
            position: absolute; top: 1.5rem; right: 1.5rem;
            width: 3rem; height: 3rem; display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(201,168,76,0.2); color: var(--gold);
            background: rgba(13,13,13,0.8); backdrop-filter: blur(5px);
            transition: all 0.3s ease; z-index: 50;
        }
        .btn-close-modal:hover { background: var(--gold); color: #0d0d0d; border-color: var(--gold); }

        .input-luxury {
            width: 100%; border: 1px solid rgba(201,168,76,0.1); 
            background: #111; padding: 16px; font-size: 14px; 
            color: white; outline: none; transition: border 0.3s ease;
        }
        .input-luxury:focus { border-color: var(--gold); }

        .nav-link {
            position: relative;
            display: inline-block;
            padding: 8px 4px;
            color: var(--white);
            transition: color 0.3s ease;
            cursor: none;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background-color: var(--gold);
            transition: width 0.3s ease, background-color 0.3s ease;
        }
        .nav-link:hover {
            color: var(--gold) !important;
        }
        .nav-link:hover::after {
            width: 100%;
        }

        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="selection:bg-gold selection:text-stone-900" id="inicio">
    <div class="cursor" id="cursor"></div>
    <div class="cursor-ring" id="cursorRing"></div>

    <!-- Modals -->
    <div id="bookingModal" class="modal-overlay">
        <div class="modal-content w-full max-w-3xl mx-6 max-h-[90vh] overflow-y-auto hide-scrollbar">
            <button onclick="closeModal('bookingModal')" class="btn-close-modal">
                <span class="text-2xl">&times;</span>
            </button>
            <div class="flex flex-col items-center mb-10">
                <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-16 mb-4 logo-highlight">
                <h2 class="text-xl md:text-3xl font-bold text-gold uppercase tracking-[0.2em] md:tracking-[0.4em] text-center w-full break-words">Cita Exclusiva</h2>
            </div>
            <form action="#" id="eliteBookingForm" class="space-y-8">
                <!-- Cliente -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-[#0f0f0f] p-6 border border-stone-800/50">
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-stone-500 mb-2">Nombre Completo</label>
                        <input type="text" class="w-full bg-transparent border-b border-stone-800 pb-2 text-white focus:outline-none focus:border-gold transition-colors" required placeholder="TU NOMBRE">
                        <p id="error_name" class="text-red-500 text-[8px] uppercase tracking-widest mt-1 hidden"></p>
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-widest text-stone-500 mb-2">WhatsApp</label>
                        <div class="flex items-center gap-2 md:gap-3 border-b border-stone-800 pb-2 w-full">
                            <!-- Selector de País -->
                            <div class="relative" x-data="{ open: false, country: { name: 'Colombia', code: '+57', flag: '🇨🇴' } }" @click.away="open = false">
                                <button type="button" @click="open = !open" class="flex items-center gap-1.5 md:gap-2 px-1.5 md:px-2 py-1 bg-stone-900/50 rounded-sm border border-stone-800/50 flex-shrink-0 hover:border-gold/50 transition-colors">
                                    <span class="text-xs md:text-sm" x-text="country.flag"></span>
                                    <span class="text-[9px] md:text-[10px] font-bold text-gold" id="bf_prefix" x-text="country.code"></span>
                                    <svg class="w-2 h-2 text-stone-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" /></svg>
                                </button>
                                
                                <div x-show="open" x-transition class="absolute top-full left-0 mt-2 w-48 bg-stone-900 border border-stone-800 shadow-2xl z-50 max-h-60 overflow-y-auto hide-scrollbar">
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
                                        <div @click="country = c; open = false;" class="px-4 py-3 flex items-center gap-3 hover:bg-stone-800 cursor-pointer border-b border-stone-800/30 last:border-0 transition-colors">
                                            <span class="text-base" x-text="c.flag"></span>
                                            <div class="flex flex-col">
                                                <span class="text-[9px] uppercase tracking-widest text-stone-400" x-text="c.name"></span>
                                                <span class="text-[10px] font-bold text-gold" x-text="c.code"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <input type="tel" id="bf_whatsapp" pattern="[0-9]{7,15}" class="flex-1 min-w-0 bg-transparent text-white focus:outline-none transition-colors placeholder:text-stone-700 text-xs md:text-sm" placeholder="300 123 4567" required>
                        </div>
                        <p id="error_whatsapp" class="text-red-500 text-[8px] uppercase tracking-widest mt-1 hidden"></p>
                    </div>
                </div>

                <!-- Servicio -->
                <div>
                    <label class="block text-[9px] uppercase tracking-widest text-stone-500 mb-4 text-center font-bold">Selecciona tu Servicio</label>
                    <select id="bf_service" class="w-full bg-[#0f0f0f] border border-stone-800 text-gold p-4 uppercase tracking-widest text-xs font-bold focus:outline-none focus:border-gold transition-colors" onchange="bookingEngine.checkAvailability()">
                        <option value="" disabled selected>— Elige una Experiencia —</option>
                        @foreach($categories as $category)
                            @if($category->services->count() > 0)
                                <optgroup label="{{ $category->name }}" class="bg-black text-stone-500">
                                    @foreach($category->services as $svc)
                                        <option value="{{ $svc->id }}" data-duration="{{ $svc->duration_minutes ?? 45 }}" class="text-white">{{ $svc->name }} — ${{ number_format($svc->price, 0) }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endforeach
                    </select>
                </div>

                <!-- Profesional -->
                <div>
                    <label class="block text-[9px] uppercase tracking-widest text-stone-500 mb-4 text-center font-bold">Elige a tu Profesional</label>
                    <div class="flex flex-nowrap overflow-x-auto gap-4 pb-4 hide-scrollbar justify-start md:justify-center px-4 md:px-0">
                        @foreach($professionals as $prof)
                            <label class="cursor-pointer group flex-shrink-0">
                                <input type="radio" name="professional_id" value="{{ $prof->id }}" class="hidden peer" onchange="bookingEngine.checkAvailability()">
                                <div class="w-20 h-20 md:w-28 md:h-28 rounded-full overflow-hidden border-2 border-stone-800 group-hover:border-gold/50 peer-checked:border-gold peer-checked:shadow-[0_0_15px_rgba(201,168,76,0.5)] transition-all grayscale opacity-70 peer-checked:grayscale-0 peer-checked:opacity-100 flex items-center justify-center bg-stone-900 mx-auto">
                                    @if($prof->image_path)
                                        <img src="{{ asset('storage/' . $prof->image_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="text-stone-700 text-lg font-bold">{{ substr($prof->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <div class="text-center mt-3">
                                    <p class="text-[9px] uppercase tracking-[0.2em] text-white peer-checked:text-gold transition-colors font-bold">{{ $prof->name }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Fecha y Hora -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-[#0f0f0f] p-6 border border-stone-800/50" x-data="calendarEngine()">
                    <div>
                        <label class="block text-[9px] uppercase tracking-widest text-stone-500 mb-4 font-bold">Día de Reserva</label>
                        <!-- Calendario Custom -->
                        <div class="bg-black border border-stone-800 p-4">
                            <div class="flex justify-between items-center mb-4 px-2">
                                <button type="button" @click="prevMonth()" class="text-gold hover:text-white transition-colors text-lg">&larr;</button>
                                <span class="text-[10px] uppercase tracking-[0.3em] font-black text-white" x-text="monthName + ' ' + year"></span>
                                <button type="button" @click="nextMonth()" class="text-gold hover:text-white transition-colors text-lg">&rarr;</button>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center mb-2">
                                <template x-for="day in ['D','L','M','X','J','V','S']">
                                    <span class="text-[8px] text-stone-600 font-bold" x-text="day"></span>
                                </template>
                            </div>
                            <div class="grid grid-cols-7 gap-1">
                                <template x-for="blank in blankDays">
                                    <div class="aspect-square"></div>
                                </template>
                                <template x-for="dateObj in daysInMonth">
                                    <button type="button" 
                                        @click="if(!dateObj.disabled) selectDate(dateObj.fullDate)"
                                        :disabled="dateObj.disabled"
                                        :style="selectedDate === dateObj.fullDate ? 'background-color: #C9A84C; color: #000; border: 1px solid #C9A84C; box-shadow: 0 0 15px rgba(201,168,76,0.6); transform: scale(1.1); z-index: 10;' : ''"
                                        :class="{
                                            'text-stone-800': dateObj.disabled,
                                            'text-stone-400 hover:border-gold/50 cursor-pointer': !dateObj.disabled && selectedDate !== dateObj.fullDate,
                                            'border border-stone-900': selectedDate !== dateObj.fullDate
                                        }"
                                        class="aspect-square flex items-center justify-center text-[10px] font-bold transition-all transform duration-300"
                                        x-text="dateObj.day">
                                    </button>
                                </template>
                            </div>
                        </div>
                        <input type="hidden" id="bf_date" name="scheduled_date" required>
                    </div>
                    <div class="flex flex-col">
                        <label class="block text-[9px] uppercase tracking-widest text-stone-500 mb-4 font-bold flex items-center justify-between">
                            Horarios <span id="bf_loader" class="hidden animate-spin w-3 h-3 border-2 border-gold border-t-transparent rounded-full"></span>
                        </label>
                        <!-- Filtros Franjas -->
                        <div class="flex gap-1 mb-4">
                            <button type="button" onclick="bookingEngine.filterSlots('all', this)" class="bf-filter-btn flex-1 py-1.5 text-[8px] uppercase tracking-tighter border border-gold text-gold font-bold bg-gold/10">Todos</button>
                            <button type="button" onclick="bookingEngine.filterSlots('morning', this)" class="bf-filter-btn flex-1 py-1.5 text-[8px] uppercase tracking-tighter border border-stone-800 text-stone-500 font-bold hover:border-gold/50">Mañana</button>
                            <button type="button" onclick="bookingEngine.filterSlots('afternoon', this)" class="bf-filter-btn flex-1 py-1.5 text-[8px] uppercase tracking-tighter border border-stone-800 text-stone-500 font-bold hover:border-gold/50">Tarde</button>
                            <button type="button" onclick="bookingEngine.filterSlots('night', this)" class="bf-filter-btn flex-1 py-1.5 text-[8px] uppercase tracking-tighter border border-stone-800 text-stone-500 font-bold hover:border-gold/50">Noche</button>
                        </div>
                        <div id="bf_slots_container" class="grid grid-cols-3 gap-2 max-h-[160px] overflow-y-auto hide-scrollbar pr-1">
                            <div class="col-span-3 text-center text-stone-600 text-[9px] uppercase tracking-widest py-4 border border-stone-800/50 bg-black/50">
                                Completa: 1) Servicio, 2) Barbero y 3) Fecha.
                            </div>
                        </div>
                        <input type="hidden" id="bf_time" name="time" required>
                    </div>
                </div>

                <!-- Resumen Dinámico -->
                <div id="bf_summary" class="hidden animate-fadeIn space-y-3 bg-gold/5 p-6 border border-gold/20">
                    <p class="text-[9px] uppercase tracking-[0.4em] text-gold font-bold mb-2">Detalles de tu Experiencia</p>
                    <div class="flex justify-between items-start gap-4">
                        <span id="bf_summary_text" class="text-white text-xs font-medium tracking-wide uppercase leading-relaxed">Corte de Cabello + Barba</span>
                        <span id="bf_summary_price" class="text-gold font-black text-sm tracking-widest flex-shrink-0">$45,000</span>
                    </div>
                    <div class="space-y-1">
                        <p id="bf_summary_dateTime" class="text-[10px] text-stone-300 uppercase tracking-widest font-bold">Martes, 24 de Marzo</p>
                        <div class="flex items-center gap-2 text-[10px] text-stone-400 uppercase tracking-widest">
                            <span id="bf_summary_start">10:00 AM</span>
                            <span class="text-stone-700">|</span>
                            <span id="bf_summary_end">10:45 AM</span>
                            <span class="text-[8px] bg-stone-800 px-1.5 py-0.5 rounded text-stone-500 ml-auto" id="bf_summary_duration">45 MIN</span>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-gold/10">
                        <p class="text-[9px] text-gold/80 italic tracking-wider flex items-center gap-2">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Favor llegar 10 minutos antes de su cita.
                        </p>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" id="bf_submit" onclick="bookingEngine.confirm()" class="w-full py-5 text-[10px] font-black uppercase tracking-[0.5em] transition-all duration-500 shadow-[0_10px_20px_-10px_rgba(201,168,76,0.3)] opacity-50 cursor-not-allowed" style="background-color: #C9A84C; color: #0A0A0A;" disabled>
                        COMPLETAR RESERVA
                    </button>
                    <p class="text-[8px] text-center text-stone-600 uppercase tracking-widest mt-4">Al confirmar, aceptas nuestras políticas de puntualidad y exclusividad.</p>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-stone-800/50 flex justify-center">
                <button onclick="closeModal('bookingModal')" class="text-[9px] uppercase tracking-[0.4em] text-stone-500 hover:text-gold transition-colors font-bold">
                    ← Cancelar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de Éxito Premium -->
    <div id="successModal" class="modal-overlay">
        <div class="modal-content w-full max-w-lg mx-6 text-center py-12 px-10">
            <div class="flex justify-center mb-8">
                <div class="w-20 h-20 rounded-full border-2 border-gold flex items-center justify-center animate-pulse shadow-[0_0_30px_rgba(201,168,76,0.3)]">
                    <svg class="w-10 h-10 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>
            <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-16 mx-auto mb-6 logo-highlight">
            <h2 class="text-2xl font-bold text-gold uppercase tracking-[0.3em] mb-4">¡Reserva Exitosa!</h2>
            <div class="space-y-4 text-stone-400 text-xs tracking-widest leading-relaxed uppercase">
                <p>Su lugar en la <span class="text-white">Experiencia Oswal</span> ha sido asegurado.</p>
                <p>Prepare sus sentidos para un servicio de distinción y elegancia.</p>
            </div>
            <div class="mt-12">
                <button onclick="closeModal('successModal')" class="btn-luxury w-full py-4 text-[10px] font-black uppercase tracking-[0.5em]">
                    <span>Entendido, gracias</span>
                </button>
            </div>
        </div>
    </div>

    <div id="loginModal" class="modal-overlay">
        <div class="modal-content w-full max-w-md mx-6 text-center">
            <button onclick="closeModal('loginModal')" class="btn-close-modal">
                <span class="text-2xl">&times;</span>
            </button>
            <div class="flex flex-col items-center mb-12">
                <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-24 mb-6 logo-highlight">
                <h2 class="text-xl font-bold text-gold uppercase tracking-[0.4em]">Acceso Elite</h2>
                <p class="text-[10px] uppercase tracking-widest text-stone-500 mt-2">Solo personal autorizado</p>
            </div>
            <form action="{{ route('login') }}" method="POST" class="space-y-6 text-left">
                @csrf
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-stone-500 mb-2">Correo Electrónico</label>
                    <input type="email" name="email" required class="input-luxury">
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-widest text-stone-500 mb-2">Contraseña</label>
                    <input type="password" name="password" required class="input-luxury">
                </div>
                <div class="flex items-center justify-between py-2">
                    <label class="flex items-center gap-2 text-[10px] uppercase tracking-widest text-stone-400">
                        <input type="checkbox" class="accent-gold"> Recordarme
                    </label>
                    <a href="#" class="text-[10px] uppercase tracking-widest text-gold hover:text-white transition">¿Olvidaste la clave?</a>
                </div>
                <button type="submit" class="btn-luxury w-full mt-6"><span>Entrar al Sistema</span></button>
            </form>
        </div>
    </div>

    <div id="expertsModal" class="modal-overlay">
        <div class="modal-content w-full max-w-5xl mx-6">
            <button onclick="closeModal('expertsModal')" class="btn-close-modal">
                <span class="text-2xl">&times;</span>
            </button>
            <div class="flex flex-col items-center mb-12">
                <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-20 mb-4 logo-highlight">
                <h2 class="text-xl font-bold text-gold uppercase tracking-[0.4em]">Maestros Barberos</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                @foreach($professionals as $idx => $pro)
                <div class="text-center group reveal reveal-delay-{{ $idx }}">
                    <div class="aspect-[3/4] bg-stone-900 mb-6 border border-stone-800 group-hover:border-gold transition-colors duration-500 flex items-center justify-center overflow-hidden">
                        @if($pro->image_path)
                            <img src="{{ asset('storage/' . $pro->image_path) }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-4xl text-gold/10 font-black uppercase">{{ substr($pro->name, 0, 1) }}</div>
                        @endif
                    </div>
                    <h3 class="text-white font-bold tracking-widest uppercase">{{ $pro->name }}</h3>
                    
                    <!-- Sistema de Estrellas Dinámico (Soporta Medias Estrellas) -->
                    <div class="flex justify-center mt-3 mb-2">
                        <div class="relative inline-block text-[10px] tracking-[0.2em]">
                            <!-- Capa Fondo (Estrellas Vacías) -->
                            <div class="flex text-stone-700">
                                <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                            </div>
                            <!-- Capa Frente (Estrellas Doradas con Ancho Dinámico) -->
                            <div class="flex text-gold absolute top-0 left-0 overflow-hidden whitespace-nowrap transition-all duration-1000" style="width: {{ ($pro->rating / 5) * 100 }}%">
                                <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
                            </div>
                        </div>
                    </div>

                    <p class="text-stone-500 text-[10px] uppercase tracking-[0.3em] font-medium mb-6">
                        @if(!empty($pro->specialties))
                            {{ implode(' • ', $pro->specialties) }}
                        @else
                            Master Barber
                        @endif
                    </p>
                    <button onclick="closeModal('expertsModal'); openModal('bookingModal'); bookingEngine.preSelectProfessional('{{ $pro->id }}')" class="px-6 py-3 border border-gold/40 text-gold text-[9px] uppercase tracking-widest font-bold hover:bg-gold hover:text-black transition-all duration-300">
                        RESERVAR CITA
                    </button>
                </div>
                @endforeach
            </div>

            <div class="mt-16 pt-8 border-t border-stone-800/50 flex justify-center">
                <button onclick="closeModal('expertsModal')" class="group flex items-center gap-4 text-[10px] uppercase tracking-[0.4em] text-stone-500 hover:text-gold transition-all duration-300">
                    <div class="w-8 h-px bg-stone-800 group-hover:w-12 group-hover:bg-gold transition-all"></div>
                    <span>Volver al Inicio</span>
                    <div class="w-8 h-px bg-stone-800 group-hover:w-12 group-hover:bg-gold transition-all"></div>
                </button>
            </div>
        </div>
    </div>

    <div id="servicesModal" class="modal-overlay">
        <div class="modal-content w-full max-w-6xl mx-6">
            <button onclick="closeModal('servicesModal')" class="btn-close-modal">
                <span class="text-2xl">&times;</span>
            </button>
            <div class="flex flex-col items-center mb-16">
                <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-20 mb-4 logo-highlight">
                <span class="text-red-500 text-[10px] uppercase tracking-[0.5em] font-semibold mb-2 block">Experiencia Elite</span>
                <h2 class="text-xl md:text-3xl font-bold text-gold uppercase tracking-[0.2em] md:tracking-[0.4em] text-center w-full break-words">Resultados Profesionales</h2>
            </div>
            
            <div class="flex flex-wrap justify-center gap-4 mb-16">
                @foreach($categories as $idx => $category)
                    <button class="category-tab px-6 py-3 border {{ $idx === 0 ? 'border-gold text-gold' : 'border-stone-800 text-stone-500 hover:text-stone-300 hover:border-stone-600' }} text-[10px] uppercase tracking-widest font-bold transition-all duration-300" onclick="switchCategory('cat-{{ $category->id }}', this)">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <div>
                @foreach($categories as $idx => $category)
                    <div id="cat-{{ $category->id }}" class="category-content w-full" style="{{ $idx === 0 ? '' : 'display: none;' }}">
                        
                        @if($category->services->count() > 1)
                        <div class="md:hidden flex items-center justify-center gap-3 mb-6 opacity-60 animate-pulse">
                            <svg class="w-3 h-3 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            <span class="text-[8px] uppercase tracking-[0.5em] text-gold font-bold">Desliza para ver más</span>
                            <svg class="w-3 h-3 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </div>
                        @endif

                        <div class="w-full overflow-x-auto pb-12 snap-x snap-mandatory hide-scrollbar">
                            <div class="flex flex-nowrap gap-6 md:gap-8 w-max min-w-full justify-start px-[7.5vw] sm:px-[calc(50vw-230px)] lg:px-[calc(50vw-200px)] xl:px-[calc(50vw-210px)]">
                                @if($category->services->count() > 0)
                                    @foreach($category->services as $svc)
                                    <div class="snap-center shrink-0 w-[85vw] sm:w-[460px] lg:w-[400px] xl:w-[420px] bg-[#0f0f0f] p-8 md:p-10 border border-stone-800/40 hover:border-gold/30 transition-all duration-500 visible flex flex-col group cursor-grab active:cursor-grabbing">
                                    <div class="flex-1">
                                        <div class="aspect-[16/10] mb-8 overflow-hidden bg-black border border-stone-800/50 group-hover:border-gold/20 transition-all duration-700">
                                            @if($svc->image_path)
                                                <img src="{{ asset('storage/' . $svc->image_path) }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 opacity-70 group-hover:opacity-100">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-stone-900 text-3xl font-black italic tracking-tighter opacity-10">OSWAL</div>
                                            @endif
                                        </div>
                                        <div class="mb-8">
                                            <div class="flex items-center gap-3 mb-4">
                                                <div class="w-6 h-[1px] bg-red-800"></div>
                                                <span class="text-[7px] text-red-500 font-bold uppercase tracking-[0.5em]">{{ $svc->category_rel->name ?? 'SIN CATEGORÍA' }}</span>
                                            </div>
                                            <h3 class="text-xl md:text-2xl font-bold text-stone-100 tracking-[0.05em] uppercase leading-tight mb-4 group-hover:text-gold transition-colors duration-500">
                                                {{ $svc->name }}
                                            </h3>
                                            <p class="font-serif-luxury italic text-stone-500 text-base md:text-lg mb-8 leading-relaxed line-clamp-2">
                                                {{ $svc->description ?: 'La excelencia en cada trazo, redescubriendo el canon de la elegancia masculina.' }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="pt-10 border-t border-stone-800/40 space-y-8">
                                        <div class="flex flex-col gap-4">
                                            <div>
                                                <span class="text-[9px] uppercase tracking-[0.4em] text-stone-600 font-bold block mb-2">Inversión del Servicio</span>
                                                <span class="text-4xl font-black text-white tracking-widest">${{ number_format($svc->price, 0) }}</span>
                                            </div>
                                            <div class="flex items-center gap-3 py-3 border-y border-stone-800/30">
                                                <span class="text-sm font-bold tracking-[0.2em]" style="color: #C9A84C;">{{ $svc->duration_minutes }} MINUTOS</span>
                                            </div>
                                        </div>
                                        <button onclick="closeModal('servicesModal'); openModal('bookingModal'); bookingEngine.preSelectService('{{ $svc->id }}')" 
                                                class="w-full py-5 text-[10px] font-black uppercase tracking-[0.5em] transition-all duration-500 transform active:scale-95 shadow-[0_10px_20px_-10px_rgba(201,168,76,0.3)] hover:shadow-[0_15px_30px_-10px_rgba(201,168,76,0.5)]"
                                                style="background-color: #C9A84C; color: #0A0A0A;">
                                            RESERVAR AHORA
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="w-full min-w-[50vw] flex justify-center py-16 text-center">
                                    <span class="text-stone-500 text-[10px] uppercase tracking-[0.4em] font-bold">Próximamente nuevos servicios de {{ $category->name }}</span>
                                </div>
                            @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-16 pt-8 border-t border-stone-800/50 flex justify-center">
                <button onclick="closeModal('servicesModal')" class="group flex items-center gap-4 text-[10px] uppercase tracking-[0.4em] text-stone-500 hover:text-gold transition-all duration-300">
                    <div class="w-8 h-px bg-stone-800 group-hover:w-12 group-hover:bg-gold transition-all"></div>
                    <span>Volver al Menú Principal</span>
                    <div class="w-8 h-px bg-stone-800 group-hover:w-12 group-hover:bg-gold transition-all"></div>
                </button>
            </div>
        </div>
    </div>

    <div id="contactModal" class="modal-overlay">
        <div class="modal-content w-full max-w-xl mx-6">
            <button onclick="closeModal('contactModal')" class="btn-close-modal">
                <span class="text-2xl">&times;</span>
            </button>
            <div class="flex flex-col items-center mb-10">
                <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-16 mb-4 logo-highlight">
                <h2 class="text-xl font-bold text-gold uppercase tracking-[0.4em]">Información</h2>
            </div>
            <div class="space-y-8">
                <div class="flex items-center gap-6 group">
                    <div class="w-12 h-12 border border-gold/20 flex items-center justify-center text-gold group-hover:border-gold transition-colors">📍</div>
                    <div><p class="text-[10px] uppercase tracking-widest text-stone-500 mb-1">Ubicación</p><p class="text-white font-medium text-sm">Calle de la Distinción #10-24, B/quilla</p></div>
                </div>
                <div class="flex items-center gap-6 group">
                    <div class="w-12 h-12 border border-gold/20 flex items-center justify-center text-gold group-hover:border-gold transition-colors">📞</div>
                    <div><p class="text-[10px] uppercase tracking-widest text-stone-500 mb-1">WhatsApp</p><p class="text-white font-medium text-sm">+57 300 123 4567</p></div>
                </div>
                <div class="flex items-center gap-6 group">
                    <div class="w-12 h-12 border border-gold/20 flex items-center justify-center text-gold group-hover:border-gold transition-colors">⏰</div>
                    <div><p class="text-[10px] uppercase tracking-widest text-stone-500 mb-1">Horarios</p><p class="text-white font-medium text-sm">Lun — Sáb | 09:00 AM - 08:00 PM</p></div>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-stone-800/50 flex justify-center">
                <button onclick="closeModal('contactModal')" class="text-[9px] uppercase tracking-[0.4em] text-stone-500 hover:text-gold transition-colors font-bold">
                    ← Volver al Inicio
                </button>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass border-b border-stone-800/50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center">
                <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-10 logo-highlight">
            </div>
            
            <!-- Menu PC -->
            <div class="hidden md:flex space-x-8 text-[11px] uppercase tracking-[0.25em] font-semibold items-center">
                <a href="#inicio" class="nav-link">Inicio</a>
                <button onclick="openModal('servicesModal')" class="nav-link uppercase font-semibold">Servicios</button>
                <button onclick="openModal('expertsModal')" class="nav-link uppercase font-semibold">Profesionales</button>
                <button onclick="openModal('contactModal')" class="nav-link uppercase font-semibold">Ubicación</button>
            </div>

            <div class="flex items-center gap-4">
                <button onclick="openModal('loginModal')" class="btn-luxury px-4 md:px-8 py-3 text-[9px] md:text-[10px]">
                    <span>INICIAR SESIÓN</span>
                </button>
                
                <!-- Hamburger Mobile -->
                <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden'); document.body.style.overflow = 'hidden';" class="md:hidden text-gold hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenu" class="hidden fixed inset-0 z-[60] pt-24 px-6 flex flex-col items-center gap-12 bg-black">
        <button onclick="document.getElementById('mobileMenu').classList.add('hidden'); document.body.style.overflow = 'auto';" class="absolute top-8 right-6 text-stone-500 hover:text-white transition-colors">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-16 mb-8 opacity-50">
        
        <a href="#inicio" onclick="document.getElementById('mobileMenu').classList.add('hidden'); document.body.style.overflow = 'auto';" class="text-xl text-white uppercase tracking-[0.3em] font-black hover:text-gold transition-colors">Inicio</a>
        <button onclick="document.getElementById('mobileMenu').classList.add('hidden'); openModal('servicesModal');" class="text-xl text-white uppercase tracking-[0.3em] font-black hover:text-gold transition-colors">Servicios</button>
        <button onclick="document.getElementById('mobileMenu').classList.add('hidden'); openModal('expertsModal');" class="text-xl text-white uppercase tracking-[0.3em] font-black hover:text-gold transition-colors">Staff</button>
        <button onclick="document.getElementById('mobileMenu').classList.add('hidden'); openModal('contactModal');" class="text-xl text-white uppercase tracking-[0.3em] font-black hover:text-gold transition-colors">Ubicación</button>
        
        <div class="mt-auto pb-12 w-full">
            <button onclick="document.getElementById('mobileMenu').classList.add('hidden'); bookingEngine.resetForm(); openModal('bookingModal');" class="w-full py-5 text-sm font-black uppercase tracking-[0.5em] bg-gold text-black">
                RESERVAR CITA
            </button>
        </div>
    </div>

    <!-- Hero Section -->
    <header class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-cover bg-center brightness-[0.35] hero-slide-1" 
                 style="background-image: url('https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&q=80&w=2000');"></div>
            <div class="absolute inset-0 bg-cover bg-center brightness-[0.35] hero-slide-2" 
                 style="background-image: url('{{ asset('images/barberia.jpeg') }}');"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-black"></div>
        </div>
        
        <div class="relative z-10 text-center max-w-4xl px-6">
            <div class="flex flex-col items-center">
                <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-32 md:h-48 mb-6 logo-highlight logo-watermark scale-110 visible">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-[1px] bg-gold"></div>
                    <h2 class="text-gold text-xs uppercase tracking-[0.6em] font-medium">Estilo & Distinción</h2>
                    <div class="w-12 h-[1px] bg-gold"></div>
                </div>
            </div>
            <p class="font-serif-luxury italic text-2xl md:text-3xl text-stone-300 mb-16 reveal reveal-delay-2">
                Donde el arte del <span class="text-red-500 font-normal not-italic">barbero clásico</span> se fusiona con la elegancia contemporánea.
            </p>
            <div class="flex flex-col md:flex-row items-center justify-center gap-8 reveal reveal-delay-3">
                <button onclick="openModal('servicesModal')" class="btn-luxury">
                    <span>Ver Catálogo</span>
                </button>
                <button onclick="bookingEngine.resetForm(); openModal('bookingModal')" class="group flex items-center gap-4 text-xs uppercase tracking-widest text-stone-400 hover:text-gold transition-colors duration-300">
                    <div class="w-10 h-px bg-stone-700 group-hover:w-16 group-hover:bg-gold transition-all duration-300"></div>
                    Agendar Cita
                </button>
            </div>
        </div>
    </header>

    <div class="marquee-strip">
        <div class="marquee-track">
            <span class="marquee-item">Corte Clásico</span>
            <span class="marquee-item">Afeitado Navaja</span>
            <span class="marquee-item">Arreglo de Barba</span>
            <span class="marquee-item">Experiencia Premium</span>
            <span class="marquee-item">Tratamientos Capilares</span>
            <span class="marquee-item">Corte Clásico</span>
            <span class="marquee-item">Afeitado Navaja</span>
            <span class="marquee-item">Arreglo de Barba</span>
            <span class="marquee-item">Experiencia Premium</span>
            <span class="marquee-item">Tratamientos Capilares</span>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black py-20 border-t border-stone-900 text-center">
        <img src="{{ asset('images/logo.jpg') }}" alt="OSWAL" class="h-20 mx-auto mb-10 logo-highlight opacity-80">
        <p class="text-stone-700 text-[10px] uppercase tracking-[0.3em]">© 2026 Diseñado por Jarlin Esquivel. Todos los derechos reservados.</p>
    </footer>

    <script>
        function calendarEngine() {
            return {
                month: new Date().getMonth(),
                year: new Date().getFullYear(),
                selectedDate: new Date().toLocaleDateString('en-CA'),
                days: ['D', 'L', 'M', 'X', 'J', 'V', 'S'],
                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                
                get monthName() { return this.monthNames[this.month]; },
                
                get blankDays() {
                    let firstDayOfMonth = new Date(this.year, this.month, 1).getDay();
                    let days = [];
                    for (let i = 0; i < firstDayOfMonth; i++) days.push(i);
                    return days;
                },
                
                get daysInMonth() {
                    let days = new Date(this.year, this.month + 1, 0).getDate();
                    let daysArr = [];
                    let today = new Date();
                    today.setHours(0,0,0,0);

                    for (let i = 1; i <= days; i++) {
                        let fullDate = `${this.year}-${String(this.month + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                        let d = new Date(this.year, this.month, i);
                        
                        // Deshabilitar días pasados solamente (Domingos ahora permitidos)
                        let disabled = d < today;

                        daysArr.push({
                            day: i,
                            fullDate: fullDate,
                            disabled: disabled
                        });
                    }
                    return daysArr;
                },

                prevMonth() {
                    if (this.month === 0) { this.month = 11; this.year--; }
                    else { this.month--; }
                },

                nextMonth() {
                    if (this.month === 11) { this.month = 0; this.year++; }
                    else { this.month++; }
                },

                selectDate(date) {
                    this.selectedDate = date;
                    document.getElementById('bf_date').value = date;
                    if (window.bookingEngine) window.bookingEngine.checkAvailability();
                }
            }
        }

        const cursor = document.getElementById('cursor');
        const cursorRing = document.getElementById('cursorRing');
        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px'; cursor.style.top = e.clientY + 'px';
            setTimeout(() => { cursorRing.style.left = e.clientX + 'px'; cursorRing.style.top = e.clientY + 'px'; }, 80);
        });

        const interactive = document.querySelectorAll('a, button, .group');
        interactive.forEach(el => {
            el.addEventListener('mouseenter', () => cursorRing.classList.add('expand'));
            el.addEventListener('mouseleave', () => cursorRing.classList.remove('expand'));
        });

        function openModal(id) {
            const m = document.getElementById(id); if(!m) return;
            m.style.display = 'flex'; setTimeout(() => m.classList.add('active'), 10);
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            const m = document.getElementById(id); if(!m) return;
            m.classList.remove('active');
            setTimeout(() => { m.style.display = 'none'; document.body.style.overflow = 'auto'; }, 500);
        }

        function switchCategory(catId, btn) {
            document.querySelectorAll('.category-content').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.category-tab').forEach(el => {
                el.classList.remove('border-gold', 'text-gold');
                el.classList.add('border-stone-800', 'text-stone-500', 'hover:text-stone-300', 'hover:border-stone-600');
            });
            document.getElementById(catId).style.display = 'grid';
            btn.classList.add('border-gold', 'text-gold');
            btn.classList.remove('border-stone-800', 'text-stone-500', 'hover:text-stone-300', 'hover:border-stone-600');
        }

        const obs = new IntersectionObserver((es) => es.forEach(e => { if(e.isIntersecting) e.target.classList.add('visible'); }), { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => obs.observe(el));

        window.bookingEngine = {
            checkAvailability: async function() {
                const serviceId = document.getElementById('bf_service').value;
                const profRadio = document.querySelector('input[name="professional_id"]:checked');
                const dateVal = document.getElementById('bf_date').value;
                const slotsContainer = document.getElementById('bf_slots_container');
                const loader = document.getElementById('bf_loader');
                const hiddenTime = document.getElementById('bf_time');
                const submitBtn = document.getElementById('bf_submit');

                hiddenTime.value = '';
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('hover:shadow-[0_15px_30px_-10px_rgba(201,168,76,0.5)]', 'transform', 'active:scale-95');
                submitBtn.innerHTML = 'COMPLETAR RESERVA';

                if(!serviceId || !profRadio || !dateVal) {
                    slotsContainer.innerHTML = '<div class="col-span-3 text-center text-stone-600 text-[9px] uppercase tracking-widest py-4 border border-stone-800/50 bg-black/50">Completa: 1) Servicio, 2) Barbero y 3) Fecha.</div>';
                    return;
                }
                
                loader.classList.remove('hidden');
                slotsContainer.innerHTML = '';
                document.getElementById('bf_summary').classList.add('hidden');

                try {
                    const url = `/api/availability?professional_id=${profRadio.value}&date=${dateVal}&service_id=${serviceId}`;
                    const res = await fetch(url);
                    const data = await res.json();
                    
                    if(!data.available_slots || data.available_slots.length === 0) {
                        slotsContainer.innerHTML = '<div class="col-span-3 text-center text-stone-500 font-bold text-[9px] uppercase tracking-widest py-4 border border-stone-800/50 bg-black/50 break-words">Agenda Llena este día</div>';
                    } else {
                        let html = '';
                        data.available_slots.forEach(slot => {
                            let formatSlot = slot; 
                            let parts = slot.split(':');
                            let h = parseInt(parts[0]);
                            let m = parts[1];
                            let ampm = h >= 12 ? 'PM' : 'AM';
                            h = h % 12; h = h ? h : 12; 
                            let hrslot = h + ':' + m + ' ' + ampm;

                            html += `<button type="button" data-time="${slot}" onclick="bookingEngine.selectTime('${slot}', '${hrslot}', this)" class="slot-btn border border-stone-800 text-stone-400 py-2 text-[10px] font-bold hover:border-gold hover:text-gold transition-all duration-300">${hrslot}</button>`;
                        });
                        slotsContainer.innerHTML = html;
                        this.filterSlots('all', document.querySelector('.bf-filter-btn')); 
                    }
                } catch (e) {
                    console.error(e);
                    slotsContainer.innerHTML = '<div class="col-span-3 text-center text-red-500 font-bold text-[9px] uppercase tracking-widest py-4 border border-red-900/30 bg-black/50">Error al cargar</div>';
                } finally {
                    loader.classList.add('hidden');
                }
            },

            selectTime: function(time, formattedTime, btnEl) {
                document.getElementById('bf_time').value = time;
                document.querySelectorAll('.slot-btn').forEach(el => {
                    el.style.backgroundColor = 'transparent';
                    el.style.color = '#a8a29e'; // stone-400
                    el.style.borderColor = '#1c1917'; // stone-800
                    el.style.boxShadow = 'none';
                    el.style.transform = 'scale(1)';
                });
                
                btnEl.style.backgroundColor = '#C9A84C'; // gold
                btnEl.style.color = '#000';
                btnEl.style.borderColor = '#C9A84C';
                btnEl.style.boxShadow = '0 0 15px rgba(201,168,76,0.6)';
                btnEl.style.transform = 'scale(1.05)';
                btnEl.style.zIndex = '10';

                // Mostrar Resumen
                const serviceSelect = document.getElementById('bf_service');
                const selectedOpt = serviceSelect.options[serviceSelect.selectedIndex];
                const serviceText = selectedOpt.text.split('—')[0].trim();
                const servicePrice = selectedOpt.text.split('—')[1].trim();
                const duration = parseInt(selectedOpt.getAttribute('data-duration') || 45);
                
                const dateVal = document.getElementById('bf_date').value;
                const profName = document.querySelector('input[name="professional_id"]:checked').closest('label').querySelector('p').innerText;

                // Calcular hora fin
                let [hh, mm] = time.split(':').map(Number);
                let endDate = new Date();
                endDate.setHours(hh, mm + duration, 0);
                
                let ehh = endDate.getHours();
                let emm = endDate.getMinutes();
                let eampm = ehh >= 12 ? 'PM' : 'AM';
                let ehh12 = ehh % 12 || 12;
                let formattedEnd = `${ehh12}:${String(emm).padStart(2, '0')} ${eampm}`;

                document.getElementById('bf_summary_text').innerText = `${serviceText} con ${profName}`;
                document.getElementById('bf_summary_price').innerText = servicePrice;
                document.getElementById('bf_summary_dateTime').innerText = dateVal;
                document.getElementById('bf_summary_start').innerText = formattedTime;
                document.getElementById('bf_summary_end').innerText = formattedEnd;
                document.getElementById('bf_summary_duration').innerText = `${duration} MIN`;
                document.getElementById('bf_summary').classList.remove('hidden');

                const submitBtn = document.getElementById('bf_submit');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.add('hover:shadow-[0_15px_30px_-10px_rgba(201,168,76,0.5)]', 'transform', 'active:scale-95');
                submitBtn.innerHTML = '✨ AGENDAR AHORA ✨';
            },

            filterSlots: function(range, btn) {
                // Update buttons
                document.querySelectorAll('.bf-filter-btn').forEach(el => {
                    el.classList.remove('border-gold', 'text-gold', 'bg-gold/10');
                    el.classList.add('border-stone-800', 'text-stone-500');
                });
                btn.classList.add('border-gold', 'text-gold', 'bg-gold/10');
                btn.classList.remove('border-stone-800', 'text-stone-500');

                const slots = document.querySelectorAll('.slot-btn');
                slots.forEach(slot => {
                    const time = slot.getAttribute('data-time');
                    const hour = parseInt(time.split(':')[0]);
                    let show = false;

                    if (range === 'all') show = true;
                    else if (range === 'morning' && hour < 12) show = true;
                    else if (range === 'afternoon' && hour >= 12 && hour < 17) show = true;
                    else if (range === 'night' && hour >= 17) show = true;

                    slot.style.display = show ? 'block' : 'none';
                });
            },

            preSelectService: function(serviceId) {
                const select = document.getElementById('bf_service');
                select.value = serviceId;
                this.checkAvailability();
            },

            preSelectProfessional: function(profId) {
                const radio = document.querySelector(`input[name="professional_id"][value="${profId}"]`);
                if(radio) {
                    radio.checked = true;
                    this.checkAvailability();
                }
            },

            confirm: async function() {
                const form = document.getElementById('eliteBookingForm');
                const nameInput = form.querySelector('input[type="text"]');
                const whatsappValue = document.getElementById('bf_whatsapp').value;
                const prefix = document.getElementById('bf_prefix').innerText;
                const serviceId = document.getElementById('bf_service').value;
                const professionalId = document.querySelector('input[name="professional_id"]:checked').value;
                const scheduledDate = document.getElementById('bf_date').value;
                const time = document.getElementById('bf_time').value;

                if(!nameInput.value || !whatsappValue) {
                    alert('Por favor, ingresa tu nombre y número de WhatsApp.');
                    return;
                }

                const fullWhatsapp = prefix + ' ' + whatsappValue;

                const submitBtn = document.getElementById('bf_submit');
                const originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="animate-pulse">PROCESANDO...</span>';

                try {
                    const response = await fetch('/api/appointments', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            name: nameInput.value,
                            whatsapp: fullWhatsapp,
                            service_id: serviceId,
                            professional_id: professionalId,
                            scheduled_date: scheduledDate,
                            time: time
                        })
                    });

                    const result = await response.json();

                    if(response.ok) {
                        closeModal('bookingModal');
                        openModal('successModal');
                        form.reset();
                        document.getElementById('bf_summary').classList.add('hidden');
                    } else if (response.status === 422) {
                        // Manejo de errores de validación de Laravel
                        const errors = result.errors || {};
                        if (errors.name) {
                            const errName = document.getElementById('error_name');
                            errName.innerText = errors.name[0];
                            errName.classList.remove('hidden');
                        }
                        if (errors.whatsapp) {
                            const errWa = document.getElementById('error_whatsapp');
                            errWa.innerText = errors.whatsapp[0];
                            errWa.classList.remove('hidden');
                        }
                        
                        const firstError = Object.values(errors)[0][0];
                        submitBtn.innerHTML = `<span class="text-red-500">${firstError.toUpperCase()}</span>`;
                        setTimeout(() => { submitBtn.innerHTML = originalText; }, 3000);
                    } else {
                        alert('Error: ' + (result.message || 'No se pudo completar la reserva.'));
                    }
                } catch (e) {
                    console.error(e);
                    alert('Ocurrió un error de conexión. Inténtalo de nuevo.');
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            },
            resetForm: function() {
                // Mantener la fecha seleccionada por defecto (hoy)
                const todayStr = new Date().toLocaleDateString('en-CA');
                document.getElementById('bf_date').value = todayStr;
                if (window.calendarEngine) window.calendarEngine.selectedDate = todayStr;

                document.getElementById('bf_service').value = '';
                document.querySelectorAll('input[name="professional_id"]').forEach(el => el.checked = false);
                document.getElementById('bf_slots_container').innerHTML = '<div class="col-span-3 text-center text-stone-600 text-[9px] uppercase tracking-widest py-4 border border-stone-800/50 bg-black/50">Completa: 1) Servicio, 2) Barbero y 3) Fecha.</div>';
                document.getElementById('bf_summary').classList.add('hidden');
                document.getElementById('bf_time').value = '';
                const submitBtn = document.getElementById('bf_submit');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.innerHTML = 'COMPLETAR RESERVA';
            }
        };
    </script>
</body>
</html>
