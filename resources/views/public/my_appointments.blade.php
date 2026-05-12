<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Citas - GestiónC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-slate-50 py-12 px-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-[3rem] shadow-2xl p-10">
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-3xl font-black text-slate-900">Mi Agenda</h2>
                <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full font-bold text-sm">Cédula: {{ $cedula }}</span>
            </div>

            @if($citas->isEmpty())
                <div class="text-center py-20">
                    <i class="fa-solid fa-calendar-xmark text-6xl text-slate-200 mb-4"></i>
                    <p class="text-slate-500 font-medium text-lg">No tienes citas registradas actualmente.</p>
                </div>
            @else
                <div class="space-y-6">
                    @foreach($citas as $cita)
                        <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100 flex flex-col md:flex-row justify-between items-center gap-6">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-white rounded-2xl shadow-sm flex items-center justify-center text-indigo-600">
                                    <i class="fa-solid fa-clock-rotate-left text-2xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-xl text-slate-900">{{ $cita->reason }}</p>
                                    <p class="text-sm text-slate-500 italic">
                                        {{ $cita->status == 'programada' ? 'Asignada para: ' . $cita->schedule['date'] : 'Esperando asignación de fecha' }}
                                    </p>
                                </div>
                            </div>
                            
                            <div>
                                @if($cita->status == 'pendiente')
                                    <span class="px-6 py-2 bg-amber-100 text-amber-700 rounded-full font-black text-xs uppercase">Pendiente Aprobación</span>
                                @else
                                    <span class="px-6 py-2 bg-emerald-100 text-emerald-700 rounded-full font-black text-xs uppercase">Cita Confirmada</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-12 text-center">
                <a href="{{ route('home') }}" class="text-indigo-600 font-bold hover:underline">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Regresar al Portal Principal
                </a>
            </div>
        </div>
    </div>
</body>
</html>