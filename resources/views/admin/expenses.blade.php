@extends('layouts.admin')

@section('header', 'Gestión de Gastos')

@section('content')
<div class="bg-white border border-stone-200 shadow-sm rounded-none p-8">
    <div class="flex justify-between items-center mb-8">
        <h3 class="text-xl font-bold text-stone-900 tracking-widest uppercase">Egresos Registrados</h3>
        <button class="bg-stone-900 text-white px-6 py-2 text-xs font-bold uppercase tracking-widest hover:bg-gold hover:text-stone-900 transition border border-stone-900">Registrar Gasto</button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-stone-100 pb-4">
                    <th class="py-4 text-[10px] uppercase tracking-widest text-stone-500 font-bold">Concepto</th>
                    <th class="py-4 text-[10px] uppercase tracking-widest text-stone-500 font-bold">Categoría</th>
                    <th class="py-4 text-[10px] uppercase tracking-widest text-stone-500 font-bold">Fecha</th>
                    <th class="py-4 text-[10px] uppercase tracking-widest text-stone-500 font-bold text-right">Monto</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-50">
                @foreach($expenses as $expense)
                <tr class="hover:bg-stone-50/50 transition border-b border-stone-100">
                    <td class="py-6 text-sm font-bold text-stone-900 uppercase tracking-widest">{{ $expense->name }}</td>
                    <td class="py-6"><span class="bg-stone-100 px-3 py-1 text-[10px] font-bold text-stone-500 uppercase tracking-widest">{{ $expense->category }}</span></td>
                    <td class="py-6 text-sm text-stone-400">{{ $expense->created_at->format('d M, Y') }}</td>
                    <td class="py-6 text-right font-bold text-red-700">-${{ number_format($expense->amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
