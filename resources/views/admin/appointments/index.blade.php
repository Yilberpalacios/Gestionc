@extends('layouts.admin')

@section('title', 'Registro General de Citas')

@section('content')
<div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex flex-col md:flex-row justify-between items-md-center gap-4">
        <div>
            <h3 class="text-xl font-black text-slate-900">Historial Completo</h3>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Consulta de registros en MongoDB</p>
        </div>
        
        <div class="relative group">
            <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-600 transition-colors"></i>
            <input type="text" placeholder="Buscar paciente o especialidad..." 
                   class="pl-12 pr-6 py-3 rounded-2xl bg-white border border-slate-200 outline-none focus:ring-2 focus:ring-indigo-600 transition text-sm font-medium w-full md:w-80">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                    <th class="px-8 py-5">Fecha de Registro</th>
                    <th class="px-8 py-5">Paciente</th>
                    <th class="px-8 py-5">Especialidad</th>
                    <th class="px-8 py-5">Estado Actual</th>
                    <th class="px-8 py-5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($appointments as $app)
                <tr class="hover:bg-slate-50 transition-colors group">
                    <td class="px-8 py-6 text-sm font-bold text-slate-500">
                        {{ \Carbon\Carbon::parse($app->created_at)->format('d/m/Y') }}
                        <span class="block text-[10px] font-medium text-slate-300 uppercase tracking-tighter">
                            {{ \Carbon\Carbon::parse($app->created_at)->format('H:i A') }}
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <p class="text-sm font-black text-slate-900 leading-tight">{{ $app->patient_name }}</p>
                        <p class="text-xs font-medium text-slate-400">ID: {{ $app->patient_document }}</p>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-2 text-slate-600 font-bold text-xs uppercase italic">
                            <i class="fa-solid fa-briefcase-medical text-[10px] text-indigo-400"></i>
                            {{ $app->specialty }}
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="inline-flex px-3 py-1 rounded-full text-[9px] font-black uppercase
                            {{ $app->status == 'pendiente' ? 'bg-amber-100 text-amber-600' : '' }}
                            {{ $app->status == 'programada' ? 'bg-emerald-100 text-emerald-600' : '' }}
                            {{ $app->status == 'cancelada' ? 'bg-red-100 text-red-600' : '' }}">
                            {{ $app->status }}
                        </span>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="openViewModal({{ json_encode($app) }})" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition flex items-center justify-center">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </button>
                            @if($app->status == 'pendiente')
                            <form action="{{ route('web.appointments.delete', $app->id) }}" method="POST" onsubmit="return confirm('¿Eliminar registro?')">
                                @csrf
                                @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-500 transition flex items-center justify-center">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-20 text-center">
                        <div class="flex flex-col items-center gap-4">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-200">
                                <i class="fa-solid fa-folder-open text-4xl"></i>
                            </div>
                            <p class="text-slate-400 font-bold italic">No se han encontrado registros de citas.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($appointments->hasPages())
    <div class="p-8 bg-slate-50/30 border-t border-slate-50">
        {{ $appointments->links() }}
    </div>
    @endif
</div>

<!-- Modal para ver detalles de la cita -->
<div id="viewAppointmentModal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/40 backdrop-blur-sm" onclick="closeViewModal()"></div>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-black text-slate-900">Detalles de la Cita</h3>
                <button onclick="closeViewModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="space-y-4 text-sm text-slate-700">
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Paciente</p>
                    <p class="font-bold" id="modal_patient_name"></p>
                    <p class="text-xs text-slate-500" id="modal_patient_document"></p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Motivo de la Cita</p>
                    <p id="modal_reason"></p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Especialidad</p>
                    <p id="modal_specialty"></p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Estado</p>
                    <span id="modal_status" class="px-3 py-1 rounded-full text-[9px] font-black uppercase"></span>
                </div>
                <div id="modal_schedule_section" class="hidden">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 mt-4">Programación</p>
                    <p><i class="fa-solid fa-calendar-alt mr-2 text-indigo-500"></i><span id="modal_schedule_date"></span></p>
                    <p><i class="fa-solid fa-clock mr-2 text-indigo-500"></i><span id="modal_schedule_time"></span></p>
                    <p><i class="fa-solid fa-user-md mr-2 text-indigo-500"></i><span id="modal_doctor_name"></span></p>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 mt-4">Registrada el</p>
                    <p id="modal_created_at"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openViewModal(app) {
        document.getElementById('modal_patient_name').innerText = app.patient_name;
        document.getElementById('modal_patient_document').innerText = 'ID: ' + app.patient_document;
        document.getElementById('modal_reason').innerText = app.reason;
        document.getElementById('modal_specialty').innerText = app.specialty;

        const statusSpan = document.getElementById('modal_status');
        statusSpan.innerText = app.status;
        statusSpan.className = 'px-3 py-1 rounded-full text-[9px] font-black uppercase'; // Reset classes
        if (app.status === 'pendiente') {
            statusSpan.classList.add('bg-amber-100', 'text-amber-600');
        } else if (app.status === 'programada') {
            statusSpan.classList.add('bg-emerald-100', 'text-emerald-600');
        } else if (app.status === 'cancelada') {
            statusSpan.classList.add('bg-red-100', 'text-red-600');
        }

        const scheduleSection = document.getElementById('modal_schedule_section');
        if (app.status === 'programada' && app.schedule) {
            document.getElementById('modal_schedule_date').innerText = app.schedule.date;
            document.getElementById('modal_schedule_time').innerText = app.schedule.time;
            document.getElementById('modal_doctor_name').innerText = app.doctor_name || 'No asignado';
            scheduleSection.classList.remove('hidden');
        } else {
            scheduleSection.classList.add('hidden');
        }

        // Formatear la fecha de registro
        const createdAt = new Date(app.created_at);
        const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        document.getElementById('modal_created_at').innerText = createdAt.toLocaleDateString('es-ES', options);

        document.getElementById('viewAppointmentModal').classList.remove('hidden');
    }

    function closeViewModal() {
        document.getElementById('viewAppointmentModal').classList.add('hidden');
    }
</script>
@endsection