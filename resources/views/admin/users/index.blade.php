@extends('layouts.admin')

@section('title', 'Gestión de Staff')

@section('content')
<div class="grid lg:grid-cols-3 gap-8">
    
    <div class="space-y-6">
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm sticky top-28">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 bg-indigo-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-100">
                    <i class="fa-solid fa-user-plus text-lg"></i>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-900">Nuevo Usuario</h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Registrar personal médico</p>
                </div>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Nombre Completo</label>
                    <input type="text" name="name" required placeholder="Ej: Dr. Sharly Andres"
                           class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold text-slate-700 transition">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Email Institucional</label>
                    <input type="email" name="email" required placeholder="staff@gestionc.com"
                           class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold text-slate-700 transition">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Asignar Rol</label>
                    <select name="role" onchange="toggleSpecialty(this, 'create-spec')" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold text-slate-700 transition appearance-none cursor-pointer">
                        <option value="Recepcionista">Recepcionista</option>
                        <option value="Médico">Médico</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                </div>

                <div id="create-spec" class="space-y-1 hidden">
                    <label class="text-[10px] font-black text-indigo-500 uppercase tracking-widest ml-2">Especialidad</label>
                    <input type="text" name="specialty" placeholder="Ej: Pediatría"
                           class="w-full px-6 py-4 rounded-2xl bg-indigo-50 border-none ring-1 ring-indigo-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold text-slate-700 transition">
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Contraseña</label>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold text-slate-700 transition">
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-bold text-sm uppercase tracking-widest hover:bg-indigo-600 transition shadow-2xl active:scale-95">
                    Crear Cuenta <i class="fa-solid fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
            <h3 class="text-xl font-black text-slate-900">Directorio Staff</h3>
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                {{ count($users) }} Miembros Activos
            </div>
        </div>

        <div class="overflow-x-auto p-4">
            <table class="w-full">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] border-b border-slate-50">
                        <th class="px-6 py-4 text-left">Usuario</th>
                        <th class="px-6 py-4 text-left">Rol / Especialidad</th>
                        <th class="px-6 py-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($users as $user)
                    <tr class="hover:bg-slate-50 transition-colors group">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center font-bold text-slate-400 uppercase">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-sm font-black text-slate-900 leading-tight">{{ $user->name }}</p>
                                    <p class="text-xs font-medium text-slate-400 italic">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="inline-block px-3 py-1 rounded-full text-[9px] font-black uppercase mb-1
                                {{ $user->role == 'Administrador' ? 'bg-indigo-100 text-indigo-600' : '' }}
                                {{ $user->role == 'Médico' ? 'bg-emerald-100 text-emerald-600' : '' }}
                                {{ $user->role == 'Recepcionista' ? 'bg-amber-100 text-amber-600' : '' }}">
                                {{ $user->role }}
                            </span>
                            @if($user->specialty)
                                <p class="text-[10px] font-bold text-slate-400 ml-1">{{ $user->specialty }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex justify-center gap-3">
                                <button onclick="openEditModal({{ json_encode($user) }})" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-indigo-50 hover:text-indigo-600 transition flex items-center justify-center">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </button>
                                
                                <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('¿Eliminar a este usuario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-500 transition flex items-center justify-center">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="editModal" class="fixed inset-0 z-[60] hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/40 backdrop-blur-sm" onclick="closeEditModal()"></div>
        <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-[2.5rem] shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-black text-slate-900">Editar Perfil Staff</h3>
                <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <input type="text" name="name" id="edit_name" placeholder="Nombre" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold">
                <input type="email" name="email" id="edit_email" placeholder="Email" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold">
                
                <div class="grid grid-cols-2 gap-4">
                    <select name="role" id="edit_role" onchange="toggleSpecialty(this, 'edit-spec-container')" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold">
                        <option value="Recepcionista">Recepcionista</option>
                        <option value="Médico">Médico</option>
                        <option value="Administrador">Administrador</option>
                    </select>
                    <input type="password" name="password" placeholder="Nueva Clave (Opcional)" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none ring-1 ring-slate-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold">
                </div>

                <div id="edit-spec-container" class="hidden">
                    <input type="text" name="specialty" id="edit_specialty" placeholder="Especialidad" class="w-full px-6 py-4 rounded-2xl bg-indigo-50 border-none ring-1 ring-indigo-100 focus:ring-2 focus:ring-indigo-600 outline-none font-bold">
                </div>

                <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-bold uppercase tracking-widest shadow-lg shadow-indigo-100 mt-4">Actualizar Datos</button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleSpecialty(select, containerId) {
        const container = document.getElementById(containerId);
        container.classList.toggle('hidden', select.value !== 'Médico');
    }

    function openEditModal(user) {
        document.getElementById('edit_name').value = user.name;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_role').value = user.role;
        document.getElementById('edit_specialty').value = user.specialty || '';
        
        toggleSpecialty(document.getElementById('edit_role'), 'edit-spec-container');
        
        document.getElementById('editForm').action = `/admin/users/${user._id}`;
        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection