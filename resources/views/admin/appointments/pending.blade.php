@extends('layouts.admin')

@section('title', 'Bandeja de Solicitudes')

@section('content')
<div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-50 bg-slate-50/30">
        <h3 class="text-xl font-black text-slate-900">Solicitudes por Agendar</h3>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Pendientes de asignación médica</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                    <th class="px-8 py-5">Paciente</th>
                    <th class="px-8 py-5">Especialidad Requerida</th>
                    <th class="px-8 py-5">Motivo</th>
                    <th class="px-8 py-5 text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($pending as $item)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-8 py-6">
                        <p class="text-sm font-black text-slate-900">{{ $item->patient_name }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase italic">Tel: {{ $item->contact }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-600 text-[10px] font-black uppercase">
                            {{ $item->specialty }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-xs text-slate-500 font-medium italic max-w-xs truncate">{{ $item->reason }}</p>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <button onclick="openScheduleModal({{ json_encode($item) }})" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl font-bold text-xs hover:bg-indigo-600 transition shadow-lg">
                            Agendar Médico
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-20 text-center text-slate-400 font-bold italic">No hay solicitudes pendientes en este momento.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div id="scheduleModal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeScheduleModal()"></div>
        <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md p-10 relative z-10 transition-all">
            <h3 class="text-2xl font-black text-slate-900 mb-2">Programar Cita</h3>
            <p id="modal_patient_name" class="text-indigo-600 font-bold text-sm mb-8 uppercase tracking-widest"></p>

            <form id="scheduleForm" method="POST" class="space-y-5">
                @csrf
                @method('PATCH')
                
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Seleccionar Médico</label>
                    <select name="doctor_id" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold">
                        @foreach($doctors as $doc)
                            <option value="{{ $doc->id }}">{{ $doc->name }} ({{ $doc->specialty ?? 'General' }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Fecha</label>
                        <input type="date" name="appointment_date" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold" min="{{ \Carbon\Carbon::today()->toDateString() }}">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Hora</label>
                        <input type="time" name="appointment_time" required class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold">
                    </div>
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-bold uppercase tracking-widest shadow-xl shadow-indigo-100 mt-4 hover:bg-indigo-700 transition">
                    Confirmar Agenda
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openScheduleModal(appointment) {
        document.getElementById('modal_patient_name').innerText = "Paciente: " + appointment.patient_name;
        document.getElementById('scheduleForm').action = `/admin/appointments/${appointment._id}/approve`;
        document.getElementById('scheduleModal').classList.remove('hidden');
    }
    function closeScheduleModal() {
        document.getElementById('scheduleModal').classList.add('hidden');
    }
</script>
@endsection