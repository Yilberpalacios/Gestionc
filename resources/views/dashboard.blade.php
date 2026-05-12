@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4">
            <i class="fa-solid fa-user-injured text-xl"></i>
        </div>
        <p class="text-slate-400 text-xs font-black uppercase tracking-widest">Total Pacientes</p>
        <h3 class="text-3xl font-black text-slate-900">{{ $totalPatients ?? 0 }}</h3>
    </div>

    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4">
            <i class="fa-solid fa-calendar-day text-xl"></i>
        </div>
        <p class="text-slate-400 text-xs font-black uppercase tracking-widest">Citas Hoy</p>
        <h3 class="text-3xl font-black text-slate-900">{{ $todayAppointments ?? 0 }}</h3>
    </div>

    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4">
            <i class="fa-solid fa-user-md text-xl"></i>
        </div>
        <p class="text-slate-400 text-xs font-black uppercase tracking-widest">Staff Activo</p>
        <h3 class="text-3xl font-black text-slate-900">{{ $totalStaff ?? 0 }}</h3>
    </div>
</div>

<div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm">
    <h3 class="text-lg font-black text-slate-900 mb-6">Solicitudes de Citas Recientes</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-slate-400 text-[10px] uppercase tracking-widest border-b border-slate-50">
                    <th class="pb-4 font-black">Paciente</th>
                    <th class="pb-4 font-black">Especialidad</th>
                    <th class="pb-4 font-black">Estado</th>
                    <th class="pb-4 font-black text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($recentAppointments ?? [] as $app)
                <tr class="border-b border-slate-50 last:border-0">
                    <td class="py-4 font-bold text-slate-700">{{ $app->patient_name }}</td>
                    <td class="py-4 text-slate-500 font-medium">{{ $app->specialty }}</td>
                    <td class="py-4">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase bg-amber-100 text-amber-600">
                            {{ $app->status }}
                        </span>
                    </td>
                    <td class="py-4 text-right">
                        @if($app->status === 'pendiente')
                            <a href="{{ route('web.appointments.pending') }}" class="text-indigo-600 font-black text-xs hover:underline">Gestionar</a>
                        @else
                            <a href="{{ route('web.appointments.index') }}" class="text-indigo-600 font-black text-xs hover:underline">Ver</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-10 text-center text-slate-400 font-medium italic">No hay solicitudes recientes.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection