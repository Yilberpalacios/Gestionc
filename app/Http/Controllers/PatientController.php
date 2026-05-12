<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Listar todos los pacientes
    public function index()
    {
        $patients = Patient::all();
        return view('patients.index', compact('patients'));
    }

    // Guardar un nuevo paciente
    public function store(Request $request)
    {
        $patient = Patient::create($request->all());
        return response()->json([
            'message' => 'Paciente creado con éxito en MongoDB',
            'data' => $patient
        ], 201);
    }

    // Mostrar un paciente específico
    public function show($id)
    {
        $patient = Patient::find($id);
        if (!$patient) {
            return response()->json(['message' => 'Paciente no encontrado'], 404);
        }
        return $patient;
    }
}