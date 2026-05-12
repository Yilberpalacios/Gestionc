<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GestiónC - Panel Administrativo</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc; 
        }
        /* Personalización de scroll */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        
        .sidebar-link:hover { background: rgba(255, 255, 255, 0.05); color: white; }
        .active-nav { 
            background: #4f46e5 !important; 
            color: white !important; 
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3); 
        }
    </style>
</head>
<body class="flex min-h-screen overflow-hidden">

    <aside class="w-72 bg-slate-900 text-slate-400 flex flex-col h-screen fixed left-0 top-0 z-50 shadow-2xl">
        <div class="p-8">
            <div class="flex items-center gap-3 text-white mb-12">
                <div class="bg-indigo-600 w-10 h-10 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <i class="fa-solid fa-plus text-sm"></i>
                </div>
                <span class="text-2xl font-black tracking-tighter">GestiónC</span>
            </div>

            <nav class="space-y-2">
                <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] ml-4 mb-4">Menú Principal</p>
                
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('dashboard') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-chart-pie text-lg"></i> Dashboard
                </a>

                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/users*') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-users-gear text-lg"></i> Personal Staff
                </a>

                <a href="{{ route('admin.appointments.all') }}" 
                   class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/appointments/all') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-calendar-check text-lg"></i> Agenda Global
                </a>

                <a href="{{ route('web.appointments.pending') }}" 
                   class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/appointments/pending') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left text-lg"></i> Solicitudes
                </a>

                <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] ml-4 mt-10 mb-4">Sistema</p>

                <a href="{{ route('admin.audit.index') }}" 
                   class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/audit*') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-shield-halved text-lg"></i> Auditoría
                </a>

                <a href="{{ route('web.patients.index') }}" 
                   class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/patients*') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-hospital-user text-lg"></i> Pacientes
                </a>
                @if(Auth::check())
                    @if(Auth::user()->role === 'Administrador')
                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('dashboard') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-chart-pie text-lg"></i> Dashboard
                        </a>
                        <a href="{{ route('admin.users.index') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/users*') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-users-gear text-lg"></i> Personal Staff
                        </a>
                        <a href="{{ route('admin.appointments.all') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/appointments/all') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-calendar-check text-lg"></i> Registro General
                        </a>
                        <a href="{{ route('web.appointments.pending') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/appointments/pending') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-clock-rotate-left text-lg"></i> Solicitudes Pendientes
                        </a>
                        <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] ml-4 mt-10 mb-4">Sistema</p>
                        <a href="{{ route('admin.audit.index') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/audit*') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-shield-halved text-lg"></i> Auditoría
                        </a>
                        <a href="{{ route('web.patients.index') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/patients*') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-hospital-user text-lg"></i> Pacientes
                        </a>
                    @elseif(Auth::user()->role === 'Médico')
                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('dashboard') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-chart-pie text-lg"></i> Dashboard
                        </a>
                        <a href="{{ route('web.appointments.index') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/appointments/agenda') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-calendar-check text-lg"></i> Mi Agenda
                        </a>
                    @elseif(Auth::user()->role === 'Recepcionista')
                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('dashboard') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-chart-pie text-lg"></i> Dashboard
                        </a>
                        <a href="{{ route('web.appointments.pending') }}" 
                           class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold transition sidebar-link {{ Request::is('admin/appointments/pending') ? 'active-nav' : '' }}">
                            <i class="fa-solid fa-clock-rotate-left text-lg"></i> Solicitudes Pendientes
                        </a>
                    @endif
                @endif
            </nav>
        </div>

        <div class="mt-auto p-8 border-t border-white/5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-4 px-6 py-4 rounded-2xl font-bold text-red-400 hover:bg-red-500/10 transition group">
                    <i class="fa-solid fa-right-from-bracket group-hover:translate-x-1 transition-transform"></i> 
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 ml-72 h-screen overflow-y-auto">
        
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-40 px-12 py-6 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h2 class="text-sm font-black text-slate-400 uppercase tracking-[0.2em]">
                    @yield('title', 'Bienvenido')
                </h2>
            </div>

            <div class="flex items-center gap-5">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-black text-slate-900 leading-none mb-1">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest">{{ Auth::user()->role }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 font-black shadow-sm uppercase">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            </div>
        </header>

        <div class="p-12">
            @yield('content')
        </div>

    </main>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '¡Hecho!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false,
            customClass: { popup: 'rounded-[2rem]' }
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: "{{ session('error') }}",
            customClass: { popup: 'rounded-[2rem]' }
        });
    </script>
    @endif

</body>
</html>