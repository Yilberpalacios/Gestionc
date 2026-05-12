@extends('layouts.admin')

@section('title', 'Auditoría del Sistema')

@section('content')
<div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-50 bg-slate-50/30">
        <h3 class="text-xl font-black text-slate-900">Registro de Actividad</h3>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Historial de movimientos en el sistema</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                    <th class="px-8 py-5">Fecha</th>
                    <th class="px-8 py-5">Usuario</th>
                    <th class="px-8 py-5">Acción</th>
                    <th class="px-8 py-5">Detalles</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                {{-- Aquí iría la lógica para mostrar los registros de auditoría --}}
                <tr><td colspan="4" class="py-10 text-center text-slate-400 font-medium italic">No hay registros de auditoría disponibles.</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection