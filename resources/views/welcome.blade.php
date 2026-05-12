<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GestiónC - Portal del Paciente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .soft-shadow { shadow: 0 20px 25px -5px rgb(0 0 0 / 0.05), 0 8px 10px -6px rgb(0 0 0 / 0.05); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 flex flex-col min-h-screen">

    <nav class="container mx-auto px-6 py-8 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <div class="bg-indigo-600 p-2.5 rounded-2xl shadow-lg shadow-indigo-100">
                <i class="fa-solid fa-plus text-white text-xl"></i>
            </div>
            <span class="text-2xl font-extrabold tracking-tight">GestiónC</span>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="text-sm font-bold text-slate-500 hover:text-indigo-600 transition">Acceso Personal</a>
            <a href="{{ route('appointment.request') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
                Agendar Cita
            </a>
        </div>
    </nav>

    <main class="flex-grow container mx-auto px-6 py-12 lg:py-20 grid lg:grid-cols-2 gap-16 items-center">
        <div>
            <span class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-600 rounded-full text-xs font-extrabold uppercase tracking-wider mb-8">
                <span class="w-2 h-2 bg-indigo-600 rounded-full animate-ping"></span>
                Servicio Disponible 24/7
            </span>
            <h1 class="text-6xl lg:text-7xl font-black leading-[1.1] mb-8 text-slate-900">
                Cuidamos de ti <br>
                <span class="text-indigo-600">en todo momento.</span>
            </h1>
            <p class="text-lg text-slate-500 mb-10 max-w-lg leading-relaxed">
                Agenda tu cita médica en segundos. Sin registros complicados, solo con tu documento de identidad podrás solicitar atención profesional.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 mb-12">
                <a href="{{ route('appointment.request') }}" class="bg-indigo-600 text-white px-10 py-5 rounded-[2rem] font-bold text-lg hover:bg-indigo-700 transition-all shadow-2xl shadow-indigo-200 text-center">
                    Solicitar Turno
                </a>
                <a href="#consultar" class="bg-white text-slate-900 px-10 py-5 rounded-[2rem] font-bold text-lg border border-slate-200 hover:bg-slate-50 transition-all text-center">
                    Mis Citas
                </a>
            </div>

            <div class="flex gap-8 border-t border-slate-200 pt-8">
                <div>
                    <p class="text-3xl font-bold text-slate-900">+20</p>
                    <p class="text-sm text-slate-500 font-medium">Especialistas</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-900">24h</p>
                    <p class="text-sm text-slate-500 font-medium">Atención</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[110%] h-[110%] bg-indigo-100/50 rounded-full blur-3xl"></div>
            
            <div class="bg-white p-8 rounded-[3rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.1)] border border-white relative overflow-hidden">
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900">Próximas Citas</h3>
                        <p class="text-sm text-slate-400 font-medium">Agenda actualizada</p>
                    </div>
                    <div class="bg-slate-100 p-3 rounded-2xl">
                        <i class="fa-solid fa-calendar-day text-slate-600 text-xl"></i>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="p-5 bg-indigo-600 rounded-[2rem] text-white flex items-center gap-4 shadow-xl shadow-indigo-200">
                        <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                            <i class="fa-solid fa-user-doctor text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-lg leading-tight">Pediatría</p>
                            <p class="text-sm text-indigo-100">Dr. Carlos Martínez</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold">09:30</p>
                            <p class="text-xs text-indigo-100 font-bold uppercase">Mañana</p>
                        </div>
                    </div>

                    <div class="p-5 bg-slate-50 rounded-[2rem] text-slate-900 flex items-center gap-4 border border-slate-100">
                        <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-sm text-indigo-600">
                            <i class="fa-solid fa-stethoscope text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-lg leading-tight">Medicina General</p>
                            <p class="text-sm text-slate-400">Dra. Ana Gómez</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold">14:00</p>
                            <p class="text-xs text-slate-400 font-bold uppercase">Tarde</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t border-slate-100 flex items-center justify-between">
                    <div class="flex -space-x-3">
                        <img class="w-10 h-10 rounded-full border-4 border-white shadow-sm" src="https://i.pravatar.cc/100?u=1" alt="">
                        <img class="w-10 h-10 rounded-full border-4 border-white shadow-sm" src="https://i.pravatar.cc/100?u=2" alt="">
                        <div class="w-10 h-10 rounded-full border-4 border-white shadow-sm bg-indigo-50 flex items-center justify-center text-[10px] font-bold text-indigo-600">+15</div>
                    </div>
                    <p class="text-sm font-bold text-indigo-600 cursor-pointer hover:underline">Ver especialistas <i class="fa-solid fa-chevron-right ml-1"></i></p>
                </div>
            </div>
        </div>
    </main>

    <section id="consultar" class="py-24 container mx-auto px-6">
        <div class="bg-indigo-900 rounded-[4rem] p-12 lg:p-20 relative overflow-hidden shadow-3xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            
            <div class="max-w-xl">
                <h2 class="text-4xl lg:text-5xl font-extrabold text-white mb-6">Consulta tu cita agendada</h2>
                <p class="text-indigo-200 mb-10 text-lg leading-relaxed">
                    No necesitas recordar contraseñas. Ingresa tu número de documento y verifica el estado de tu turno en tiempo real.
                </p>
                <form action="{{ route('patient.check') }}" method="POST" class="bg-white p-3 rounded-3xl flex flex-col sm:flex-row gap-2 shadow-2xl">
                    @csrf
                    <input type="text" name="document_number" placeholder="Número de cédula..." required
                           class="flex-1 px-6 py-4 rounded-2xl bg-slate-50 border-none outline-none text-slate-900 font-bold">
                    <button type="submit" class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg">
                        Consultar Ahora
                    </button>
                </form>
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-100 pt-16 pb-8">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-start gap-12 mb-12">
                <div class="max-w-xs">
                    <div class="flex items-center gap-2 mb-6">
                        <div class="bg-indigo-600 p-2 rounded-xl">
                            <i class="fa-solid fa-plus text-white text-sm"></i>
                        </div>
                        <span class="text-xl font-black tracking-tight">GestiónC</span>
                    </div>
                    <p class="text-slate-500 text-sm leading-relaxed">
                        Sistema inteligente de gestión hospitalaria diseñado para optimizar la atención al paciente y la eficiencia médica.
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-12">
                    <div>
                        <h4 class="font-bold text-slate-900 mb-4">Servicios</h4>
                        <ul class="text-slate-500 text-sm space-y-2">
                            <li><a href="#" class="hover:text-indigo-600 transition">Citas Médicas</a></li>
                            <li><a href="#" class="hover:text-indigo-600 transition">Especialistas</a></li>
                            <li><a href="#" class="hover:text-indigo-600 transition">Urgencias</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 mb-4">Soporte</h4>
                        <ul class="text-slate-500 text-sm space-y-2">
                            <li><a href="#" class="hover:text-indigo-600 transition">Preguntas Frecuentes</a></li>
                            <li><a href="#" class="hover:text-indigo-600 transition">Contacto</a></li>
                            <li><a href="#" class="hover:text-indigo-600 transition">Ayuda</a></li>
                        </ul>
                    </div>
                    <div class="hidden sm:block">
                        <h4 class="font-bold text-slate-900 mb-4">Legal</h4>
                        <ul class="text-slate-500 text-sm space-y-2">
                            <li><a href="#" class="hover:text-indigo-600 transition">Privacidad</a></li>
                            <li><a href="#" class="hover:text-indigo-600 transition">Términos</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center pt-8 border-t border-slate-50 gap-4">
                <p class="text-slate-400 text-xs font-medium">
                    © 2026 GestiónC Hospital. Desarrollado por Sharly Andres Mosquera.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
    <script>
        Swal.fire({
            title: '¡Excelente!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#4f46e5',
            customClass: {
                popup: 'rounded-[2.5rem]',
                confirmButton: 'rounded-2xl px-6 py-3 font-bold'
            }
        });
    </script>
    @endif
</body>
</html>