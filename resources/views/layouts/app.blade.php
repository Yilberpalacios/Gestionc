<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel GestiónC - Hospital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f1f5f9; }
        .sidebar-item:hover { background: rgba(79, 70, 229, 0.1); color: #4f46e5; }
        .active-nav { background: #4f46e5; color: white !important; shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4); }
    </style>
</head>
<body class="flex min-h-screen overflow-hidden">

    <aside class="w-72 bg-white border-r border-slate-100 flex flex-col h-screen sticky top-0">
        <div class="p-8">
            <div class="flex items-center gap-3 mb-10">
                <div class="bg-indigo-600 w-8 h-8 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-100">
                    <i class="fa-solid fa-plus text-white text-xs"></i>
                </div>
                <span class="text-xl font-black tracking-tighter">GestiónC</span>
            </div>

            <nav class="space-y-2">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-4 mb-4">Menú Principal</p>
                
                <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold text-slate-500 transition sidebar-item {{ Request::is('dashboard') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-chart-pie text-lg"></i> Dashboard
                </a>

                <a href="{{ route('web.appointments.index') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold text-slate-500 transition sidebar-item {{ Request::is('appointments') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-calendar-check text-lg"></i> Agenda Médica
                </a>

                <a href="{{ route('web.appointments.pending') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold text-slate-500 transition sidebar-item {{ Request::is('appointments/pending') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left text-lg"></i> Solicitudes
                </a>

                <a href="{{ route('web.patients.index') }}" class="flex items-center gap-4 px-6 py-4 rounded-2xl font-bold text-slate-500 transition sidebar-item {{ Request::is('patients') ? 'active-nav' : '' }}">
                    <i class="fa-solid fa-hospital-user text-lg"></i> Pacientes
                </a>
            </nav>
        </div>

        <div class="mt-auto p-8">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-4 px-6 py-4 rounded-2xl font-bold text-red-400 hover:bg-red-50 transition">
                    <i class="fa-solid fa-right-from-bracket"></i> Salir
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 h-screen overflow-y-auto bg-slate-50/50">
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-40 px-10 py-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-sm font-bold text-slate-400 uppercase tracking-widest">
                @yield('header_title', 'Bienvenido de nuevo')
            </h2>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-sm font-black text-slate-900">{{ Auth::user()->name ?? 'Admin Staff' }}</p>
                    <p class="text-[10px] font-bold text-indigo-500 uppercase">{{ Auth::user()->role ?? 'Administrador' }}</p>
                </div>
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-bold border border-indigo-100">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
            </div>
        </header>

        <div class="p-10">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            customClass: { popup: 'rounded-2xl' }
        });
    </script>
    @endif
</body>
</html>