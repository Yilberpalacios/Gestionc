<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Turno - GestiónC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .input-premium {
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }
        .input-premium:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
    </style>
</head>
<body class="bg-[#F1F5F9] min-h-screen flex flex-col items-center">

    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-indigo-200/30 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-blue-200/20 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-2xl w-full px-6 py-12">
        <div class="flex items-center justify-between mb-12">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-slate-500 hover:text-indigo-600 transition font-bold group">
                <i class="fa-solid fa-arrow-left-long transition-transform group-hover:-translate-x-1"></i>
                Portal
            </a>
            <div class="flex items-center gap-2">
                <span class="text-xl font-black text-slate-900 tracking-tighter">GestiónC</span>
                <div class="w-6 h-6 bg-indigo-600 rounded-lg shadow-lg shadow-indigo-200 flex items-center justify-center">
                    <i class="fa-solid fa-plus text-[10px] text-white"></i>
                </div>
            </div>
        </div>

        <div class="text-center mb-10">
            <h1 class="text-4xl font-black text-slate-900 leading-tight mb-3">Nueva Solicitud</h1>
            <p class="text-slate-500 font-medium italic">Asignación de turnos mediante MongoDB</p>
        </div>

        <div class="glass-card rounded-[3.5rem] p-8 md:p-12 shadow-[0_32px_64px_-15px_rgba(0,0,0,0.05)]">
            <form action="{{ route('appointment.store') }}" method="POST" class="space-y-8">
                @csrf

                <div class="space-y-6">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-600 text-white text-xs font-bold shadow-md shadow-indigo-100">1</span>
                        <h2 class="font-extrabold text-slate-800 uppercase tracking-widest text-xs">Identificación</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="relative">
                            <label class="block text-[11px] font-black text-indigo-500 uppercase mb-2 ml-2">Cédula del Paciente</label>
                            <input type="text" name="document" placeholder="Sin puntos ni comas" required
                                   class="input-premium w-full px-6 py-4 rounded-3xl bg-white outline-none font-bold text-slate-700 placeholder:text-slate-300">
                        </div>
                        <div class="relative">
                            <label class="block text-[11px] font-black text-indigo-500 uppercase mb-2 ml-2">Nombre Completo</label>
                            <input type="text" name="name" placeholder="Ej: Juan Pérez" required
                                   class="input-premium w-full px-6 py-4 rounded-3xl bg-white outline-none font-bold text-slate-700 placeholder:text-slate-300">
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-4">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-600 text-white text-xs font-bold shadow-md shadow-indigo-100">2</span>
                        <h2 class="font-extrabold text-slate-800 uppercase tracking-widest text-xs">Servicio Médico</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="relative">
                            <label class="block text-[11px] font-black text-indigo-500 uppercase mb-2 ml-2">WhatsApp / Teléfono</label>
                            <input type="tel" name="phone" placeholder="312..." required
                                   class="input-premium w-full px-6 py-4 rounded-3xl bg-white outline-none font-bold text-slate-700 placeholder:text-slate-300">
                        </div>
                        <div class="relative">
                            <label class="block text-[11px] font-black text-indigo-500 uppercase mb-2 ml-2">Especialidad</label>
                            <select name="specialty" class="input-premium w-full px-6 py-4 rounded-3xl bg-white outline-none font-bold text-slate-700 appearance-none cursor-pointer">
                                <option value="Medicina General">Medicina General</option>
                                <option value="Pediatría">Pediatría</option>
                                <option value="Odontología">Odontología</option>
                                <option value="Psiquiatría">Psiquiatría</option>
                            </select>
                            <i class="fa-solid fa-chevron-down absolute right-6 bottom-5 text-slate-400 pointer-events-none"></i>
                        </div>
                    </div>
                </div>

                <div class="space-y-6 pt-4">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="flex items-center justify-center w-8 h-8 rounded-full bg-indigo-600 text-white text-xs font-bold shadow-md shadow-indigo-100">3</span>
                        <h2 class="font-extrabold text-slate-800 uppercase tracking-widest text-xs">Información Adicional</h2>
                    </div>
                    <div class="relative">
                        <label class="block text-[11px] font-black text-indigo-500 uppercase mb-2 ml-2">¿Cuál es el motivo de tu cita?</label>
                        <textarea name="reason" rows="3" placeholder="Describe brevemente tus síntomas..." required
                                  class="input-premium w-full px-8 py-6 rounded-[2.5rem] bg-white outline-none font-bold text-slate-700 placeholder:text-slate-300"></textarea>
                    </div>
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-slate-900 text-white py-6 rounded-[2.5rem] font-black text-lg hover:bg-indigo-700 transition-all shadow-2xl shadow-slate-200 flex items-center justify-center gap-3 group">
                        Confirmar Solicitud
                        <i class="fa-solid fa-arrow-right text-sm transition-transform group-hover:translate-x-2"></i>
                    </button>
                    <p class="text-center text-[10px] text-slate-400 mt-6 uppercase font-black tracking-[0.2em]">
                        Estado inicial: Pendiente de aprobación
                    </p>
                </div>
            </form>
        </div>

        <footer class="mt-12 text-center">
            <p class="text-slate-400 text-xs font-bold uppercase tracking-widest italic">GestiónC Hospital • Quibdó</p>
        </footer>
    </div>

</body>
</html>