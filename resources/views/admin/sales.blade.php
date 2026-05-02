@extends('layouts.admin')

@section('header', 'Panel de Ventas (POS)')

@section('content')
<div class="grid grid-cols-3 gap-10">
    <div class="col-span-2 bg-white border border-stone-200 p-8">
        <div class="flex justify-between items-center mb-10">
            <h3 class="text-xl font-bold text-stone-900 tracking-widest uppercase">Historial de Ventas</h3>
            <button class="bg-stone-900 text-white px-6 py-2 text-xs font-bold uppercase tracking-widest hover:bg-gold hover:text-stone-900 transition border border-stone-900">Nueva Venta</button>
        </div>
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-stone-100 text-[10px] uppercase tracking-widest text-stone-500 font-bold">
                    <th class="py-4">ID</th>
                    <th class="py-4">Fecha</th>
                    <th class="py-4">Total</th>
                    <th class="py-4">Método</th>
                    <th class="py-4 text-right">Detalle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @foreach($sales as $sale)
                <tr class="text-sm">
                    <td class="py-4 font-bold text-stone-400">#{{ $sale->id }}</td>
                    <td class="py-4 text-stone-600">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                    <td class="py-4 font-bold text-stone-900">${{ number_format($sale->total, 2) }}</td>
                    <td class="py-4 text-[10px] uppercase tracking-widest text-stone-500">{{ $sale->payment_method }}</td>
                    <td class="py-4 text-right">
                        <a href="{{ route('admin.sales.invoice', $sale->id) }}" target="_blank" class="text-[9px] font-black uppercase tracking-widest text-gold hover:text-stone-900 transition-colors bg-stone-900/5 px-3 py-1.5 rounded-none border border-gold/20 hover:bg-gold/10">
                            Ver Factura
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="bg-stone-900 text-white p-8">
        <h3 class="text-sm font-bold tracking-[0.3em] uppercase mb-8 border-b border-white/10 pb-4">Resumen de Hoy</h3>
        <div class="space-y-6">
            <div>
                <p class="text-stone-500 text-[10px] uppercase tracking-widest mb-1">Total Ingresos</p>
                <p class="text-3xl font-bold text-gold">$0.00</p>
            </div>
            <div>
                <p class="text-stone-500 text-[10px] uppercase tracking-widest mb-1">Ventas Realizadas</p>
                <p class="text-2xl font-bold">0</p>
            </div>
        </div>
    </div>
</div>
@endsection
