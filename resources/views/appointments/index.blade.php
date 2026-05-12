@extends('layouts.admin')

@section('title', 'Agenda Global de Citas')

@section('content')
<div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
    
    <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h3 class="text-xl font-black text-slate-900">Historial de Citas</h3>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Registros totales en MongoDB</p>
        </div>
        
        <div class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-2xl text-xs font-black uppercase tracking-tighter border border-indigo-100">
            {{ $appointments->total() }} Registros encontrados
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                    <th class="px-8 py-5">Fecha / Hora</th>
                    <th class="px-8 py-5">Paciente</th>
                    <th class="px-8 py-5">Especialidad</th>
                    <th class="px-8 py-5">Médico Asignado</th>
                    <th class="px-8 py-5">Estado</th>
                    <th class="px-8 py-5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($appointments as $app)
                <tr class="hover:bg-slate-50/80 transition-colors group">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white border border-slate-100 rounded-xl flex items-center justify-center text-indigo-600 shadow-sm">
                                <i class="fa-solid fa-calendar-day text-xs"></i>
                            </div>
                            <div>
                                <p class="text-sm font-black text-slate-900 leading-none">
                                    {{ $app->scheduled_date ?? 'Sin fecha' }}
                                </p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase mt-1">
                                    {{ $app->scheduled_time ?? 'Pendiente' }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-sm font-black text-slate-900 leading-tight">{{ $app->patient_name }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight italic">Cédula: {{ $app->id_number }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-tighter">
                            {{ $app->specialty }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        @if($app->doctor_name)
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                                <p class="text-sm font-bold text-slate-700">Dr. {{ $app->doctor_name }}</p>
                            </div>
                        @else
                            <span class="text-[10px] font-black text-amber-500 uppercase italic">No asignado</span>
                        @endif
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase
                            {{ $app->status == 'pendiente' ? 'bg-amber-100 text-amber-600' : '' }}
                            {{ $app->status == 'programada' ? 'bg-emerald-100 text-emerald-600' : '' }}
                            {{ $app->status == 'completada' ? 'bg-blue-100 text-blue-600' : '' }}
                            {{ $app->status == 'cancelada' ? 'bg-red-100 text-red-600' : '' }}">
                            {{ $app->status }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            <form action="{{ route('web.appointments.delete', $app->id) }}" method="POST" onsubmit="return confirm('¿Eliminar este registro permanentemente?')">
                                @csrf
                                @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-white border border-slate-100 text-slate-400 hover:text-red-500 hover:border-red-100 transition flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-24 text-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-200">
                                <i class="fa-solid fa-folder-open text-4xl"></i>
                            </div>
                            <p class="text-slate-400 font-bold italic">No hay registros de citas en la base de datos.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($appointments->hasPages())
    <div class="p-8 bg-slate-50/30 border-t border-slate-100">
        <div class="flex justify-between items-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                Mostrando {{ $appointments->firstItem() }} - {{ $appointments->lastItem() }} de {{ $appointments->total() }}
            </p>
            <div>
                {{ $appointments->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection