<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Staff - GestiónC</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .glass-login { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.5); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full">
        <div class="flex flex-col items-center mb-10">
            <div class="bg-indigo-600 p-4 rounded-[2rem] shadow-xl shadow-indigo-100 mb-4">
                <i class="fa-solid fa-plus text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">GestiónC Staff</h1>
            <p class="text-slate-400 font-medium text-sm italic">Acceso restringido a personal autorizado</p>
        </div>

        <div class="glass-login rounded-[3rem] p-10 shadow-[0_50px_100px_-20px_rgba(0,0,0,0.05)]">
            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf
                
                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Correo Institucional</label>
                    <div class="relative group">
                        <i class="fa-solid fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-600 transition-colors"></i>
                        <input type="email" name="email" required placeholder="usuario@gestionc.com"
                               class="w-full pl-14 pr-6 py-4 rounded-2xl bg-white border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none transition font-bold text-slate-700">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-2">Contraseña</label>
                    <div class="relative group">
                        <i class="fa-solid fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-600 transition-colors"></i>
                        <input type="password" name="password" required placeholder="••••••••"
                               class="w-full pl-14 pr-6 py-4 rounded-2xl bg-white border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none transition font-bold text-slate-700">
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-bold text-lg hover:bg-indigo-600 transition-all shadow-2xl active:scale-95 flex items-center justify-center gap-3">
                    Ingresar al Sistema <i class="fa-solid fa-chevron-right text-xs"></i>
                </button>
            </form>
        </div>

        <a href="{{ route('home') }}" class="block text-center mt-8 text-slate-400 font-bold text-sm hover:text-indigo-600 transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Volver al Portal de Pacientes
        </a>
    </div>

</body>
</html>