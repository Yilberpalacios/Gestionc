<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Muestra la Agenda General (Citas ya confirmadas y programadas).
     * Accesible por Admin y Médicos.
     */
    public function index()
    {
        $appointments = Appointment::where('status', 'programada')
            ->orderBy('scheduled_date', 'asc')
            ->orderBy('scheduled_time', 'asc')
            ->paginate(10); // Cambiado de get() a paginate()
        
        // Retorna la vista de la Agenda Médica (Citas programadas)
        return view('appointments.index', compact('appointments'));
    }

    /**
     * Muestra las solicitudes de citas PENDIENTES.
     * Aquí es donde el Recepcionista o Admin asigna los médicos.
     */
    public function pending()
    {
        $pending = Appointment::where('status', 'pendiente')
            ->orderBy('created_at', 'desc')
            ->get();

        // Obtenemos solo los usuarios con rol Médico para el select del modal
        $doctors = User::where('role', 'Médico')->get();

        return view('admin.appointments.pending', compact('pending', 'doctors'));
    }

    /**
     * Procesa la aprobación y agendamiento de una cita.
     * Cambia el estado de 'pendiente' a 'programada' asignando un médico.
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'doctor_id'        => 'required',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
        ]);

        $appointment = Appointment::findOrFail($id);
        $doctor = User::findOrFail($request->doctor_id);

        // Actualizamos el documento en MongoDB
        $appointment->update([
            'status'         => 'programada',
            'doctor_id'      => $doctor->id,
            'doctor_name'    => $doctor->name,
            'scheduled_date' => $request->appointment_date,
            'scheduled_time' => $request->appointment_time,
            'assigned_by'    => Auth::user()->name,
            'approved_at'    => Carbon::now(),
        ]);

        return redirect()->route('web.appointments.pending')
            ->with('success', "Cita de {$appointment->patient_name} agendada con el {$doctor->name} con éxito.");
    }

    /**
     * Cambia el estado de una cita a 'completada'.
     * Generalmente usado por el Médico tras la consulta.
     */
    public function complete($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->update(['status' => 'completada']);

        return back()->with('success', 'La consulta ha sido marcada como completada.');
    }

    /**
     * Cancela o elimina una cita del sistema.
     */
    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();

        return back()->with('success', 'La cita ha sido eliminada correctamente.');
    }

    /**
     * API / Helper para el Dashboard: Retorna conteos rápidos.
     */
    public function getStats()
    {
        return [
            'pending_count'   => Appointment::where('status', 'pendiente')->count(),
            'scheduled_today' => Appointment::where('status', 'programada')
                                    ->where('scheduled_date', Carbon::today()->toDateString())
                                    ->count(),
        ];
    }
}