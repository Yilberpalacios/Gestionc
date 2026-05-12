<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * DASHBOARD: Estadísticas rápidas
     */
    public function dashboard()
    {
        return view('dashboard', [
            'totalPatients'      => Patient::count(),
            'todayAppointments'  => Appointment::where('status', 'programada')->count(),
            'totalStaff'         => User::count(),
            'recentAppointments' => Appointment::latest()->take(5)->get()
        ]);
    }

    /**
     * CRUD USUARIOS: Listado
     */
    public function usersIndex()
    {
        // Solo el Administrador puede ver la lista de personal
        if (Auth::user()->role !== 'Administrador') {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para gestionar el personal.');
        }

        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    /**
     * CRUD USUARIOS: Guardar
     */
    public function userStore(Request $request)
    {
        if (Auth::user()->role !== 'Administrador') {
            return back()->with('error', 'Acceso denegado: Solo administradores pueden crear usuarios.');
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'specialty' => $request->specialty
        ]);

        return back()->with('success', 'Personal registrado correctamente.');
    }

    /**
     * CRUD USUARIOS: Actualizar (Para el Modal)
     */
    public function userUpdate(Request $request, $id)
    {
        if (Auth::user()->role !== 'Administrador') {
            return back()->with('error', 'No tienes permiso para actualizar información del personal.');
        }

        // Validación para asegurar que los datos sean correctos antes de guardar
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $id . ',_id',
            'role'      => 'required',
            'specialty' => 'nullable|string'
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->specialty = $request->specialty;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();
        return back()->with('success', 'Usuario actualizado.');
    }

    /**
     * CRUD USUARIOS: Eliminar
     */
    public function userDelete($id)
    {
        if (Auth::user()->role !== 'Administrador') {
            return back()->with('error', 'No tienes permiso para eliminar personal.');
        }

        if (Auth::id() == $id) return back()->with('error', 'No puedes borrarte a ti mismo.');
        User::findOrFail($id)->delete();
        return back()->with('success', 'Usuario eliminado.');
    }

    /**
     * AGENDA COMPLETA: Aquí usamos PAGINATE para evitar el error de tu captura
     */
    public function appointmentsIndex()
    {
        $appointments = Appointment::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.appointments.index', compact('appointments'));
    }

    /**
     * AUDITORÍA: Ver movimientos
     */
    public function auditIndex()
    {
        if (Auth::user()->role !== 'Administrador') {
            return redirect()->route('dashboard')->with('error', 'La auditoría solo es visible para administradores.');
        }

        $audits = Appointment::latest()->take(50)->get();
        return view('admin.audit.index', compact('audits'));
    }
}