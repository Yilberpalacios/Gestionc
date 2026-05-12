<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use Carbon\Carbon;

class PatientPortalController extends Controller
{
    /**
     * Guarda la solicitud de cita enviada por el paciente desde el portal ultra premium.
     * El estado inicial siempre es 'pendiente' para revisión del recepcionista.
     */
    public function storeRequest(Request $request)
    {
        // 1. Validación estricta de los campos del formulario
        $request->validate([
            'document'  => 'required|string|min:5',
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string',
            'specialty' => 'required|string',
            'reason'    => 'required|string|min:10',
        ]);

        try {
            // 2. Creación del documento en la colección 'appointments' de MongoDB
            Appointment::create([
                'patient_document' => $request->document,
                'patient_name'     => $request->name,
                'contact'          => $request->phone,
                'specialty'        => $request->specialty,
                'reason'           => $request->reason,
                'status'           => 'pendiente', // Clave para la bandeja de entrada del admin
            ]);

            // 3. Redirección directa a la vista de resultados del paciente
            // Esto permite que el paciente vea su cita recién creada y el mensaje de éxito de inmediato
            return redirect()->route('patient.results', ['cedula' => $request->document])
                             ->with('success', '¡Tu solicitud de cita ha sido enviada con éxito! Aquí puedes ver el estado actual.');

        } catch (\Exception $e) {
            // En caso de error de conexión con MongoDB
            return back()->withInput()->with('error', 'Hubo un problema al procesar tu solicitud. Intenta de nuevo.');
        }
    }

    /**
     * Muestra los resultados de las citas para un paciente específico vía GET.
     * Facilita la redirección tras el guardado y el manejo de mensajes flash.
     */
    public function showResults($cedula)
    {
        // Consultar en MongoDB todas las citas de este paciente
        $citas = Appointment::where('patient_document', $cedula)
                            ->orderBy('created_at', 'desc')
                            ->get();

        if ($citas->isEmpty()) {
            return redirect()->route('home')->with('info', 'No se encontraron citas registradas.');
        }

        return view('public.my_appointments', [
            'citas'  => $citas,
            'cedula' => $cedula
        ]);
    }

    /**
     * Permite al paciente consultar sus turnos usando solo su número de documento.
     */
    public function checkCitas(Request $request)
    {
        // Validar que se haya ingresado la cédula en el buscador del inicio
        $request->validate([
            'document_number' => 'required|string',
        ]);

        $cedula = $request->document_number;

        // Consultar en MongoDB todas las citas (pendientes y programadas) de este paciente
        $citas = Appointment::where('patient_document', $cedula)
                            ->orderBy('created_at', 'desc')
                            ->get();

        // Si no hay citas, regresamos con un mensaje informativo para el paciente
        if ($citas->isEmpty()) {
            return back()->with('info', 'No se encontraron citas registradas con el número de documento proporcionado.');
        }

        // Retornar la vista de resultados con los datos encontrados
        return view('public.my_appointments', [
            'citas'  => $citas,
            'cedula' => $cedula
        ]);
    }
}