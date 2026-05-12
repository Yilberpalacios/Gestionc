@extends('layouts.admin')

@section('title', 'Directorio de Pacientes')

@section('content') {{-- Agregamos la directiva @section('content') aquí --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-slate-900">Directorio de Pacientes</h2>
            <button onclick="alert('Funcionalidad para crear nuevo paciente')" class="bg-indigo-600 text-white px-4 py-2 rounded-2xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                <i class="fa-solid fa-user-plus mr-2"></i> Nuevo Paciente
            </button>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 uppercase text-sm">
                    <th class="p-4 border-b">Documento</th>
                    <th class="p-4 border-b">Nombre Completo</th>
                    <th class="p-4 border-b">Contacto</th>
                    <th class="p-4 border-b">Tipo de Sangre</th>
                    <th class="p-4 border-b">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 border-b">{{ $patient->document['type'] }}: {{ $patient->document['number'] }}</td>
                    <td class="p-4 border-b">
                        {{ $patient->name['first'] }} {{ $patient->name['last'] }}
                    </td>
                    <td class="p-4 border-b">
                        <div class="text-sm">{{ $patient->contact['email'] }}</div>
                        <div class="text-xs text-gray-500">{{ $patient->contact['phone'] }}</div>
                    </td>
                    <td class="p-4 border-b">
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-bold">
                            {{ $patient->clinicalData['bloodType'] }}
                        </span>
                    </td>
                    <td class="p-4 border-b">
                        <button onclick="alert('Ver historial del paciente ID: {{ $patient->_id }}')" class="text-indigo-600 font-black text-xs hover:underline">Ver Historial</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection