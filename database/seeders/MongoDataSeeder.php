<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;
use MongoDB\BSON\UTCDateTime;

class MongoDataSeeder extends Seeder
{
    public function run()
    {
        // Limpiamos las colecciones para empezar de cero
        User::truncate();
        Patient::truncate();
        Appointment::truncate();

        // 1. CREACIÓN DE USUARIOS (Personal del Hospital)
        $users = [
            [
                'username' => 'admin',
                'password' => Hash::make('Admin!2025'),
                'role' => 'Administrador',
                'status' => 'activo'
            ],
            [
                'username' => 'Medico1',
                'password' => Hash::make('Medico2025'),
                'role' => 'Médico',
                'specialty' => 'Pediatría',
                'profile' => ['firstName' => 'Carlos', 'lastName' => 'Martínez', 'document' => '1012345678']
            ],
            [
                'username' => 'enfermero1',
                'password' => Hash::make('Enfermero2025'),
                'role' => 'Enfermero',
                'status' => 'activo'
            ]
        ];

        foreach ($users as $u) {
            User::create($u);
        }

        // 2. IMPORTACIÓN DE PACIENTES (Datos extraídos de tu SQL)
        $patientsData = [
            [
                'doc' => '1078458590', 'fn' => 'Guillermo', 'ln' => 'Santacoloma', 
                'birth' => '1980-05-19', 'gender' => 'Masculino', 'email' => 'guillermo.s@example.com',
                'blood' => 'B+', 'history' => 'Ninguna'
            ],
            [
                'doc' => '131423566', 'fn' => 'Yilber', 'ln' => 'Palacios', 
                'birth' => '2003-10-03', 'gender' => 'Masculino', 'email' => 'yilber.p@example.com',
                'blood' => 'O-', 'history' => 'Asma'
            ],
            [
                'doc' => '1098765432', 'fn' => 'Ana', 'ln' => 'Gómez', 
                'birth' => '1992-07-12', 'gender' => 'Femenino', 'email' => 'ana.gomez@example.com',
                'blood' => 'A+', 'history' => 'Hipertensión'
            ],
            [
                'doc' => '1122334455', 'fn' => 'Carlos', 'ln' => 'Martínez', 
                'birth' => '1975-02-25', 'gender' => 'Masculino', 'email' => 'carlos.m@example.com',
                'blood' => 'AB+', 'history' => 'Diabetes'
            ]
        ];

        foreach ($patientsData as $p) {
            Patient::create([
                'document' => ['type' => 'CC', 'number' => $p['doc']],
                'name' => ['first' => $p['fn'], 'last' => $p['ln']],
                'birthDate' => new UTCDateTime(strtotime($p['birth']) * 1000),
                'gender' => $p['gender'],
                'contact' => ['email' => $p['email'], 'phone' => '3000000000'],
                'clinicalData' => [
                    'bloodType' => $p['blood'],
                    'medicalHistory' => $p['history']
                ]
            ]);
        }

        // 3. CREACIÓN DE UNA CITA DE PRUEBA
        $paciente = Patient::first();
        $medico = User::where('role', 'Médico')->first();

        Appointment::create([
            'patientId' => $paciente->_id,
            'patientName' => $paciente->name['first'] . ' ' . $paciente->name['last'],
            'doctorId' => $medico->_id,
            'doctorName' => $medico->profile['firstName'] . ' ' . $medico->profile['lastName'],
            'specialty' => $medico->specialty,
            'schedule' => [
                'date' => new UTCDateTime(strtotime('2025-06-01') * 1000),
                'time' => '10:00'
            ],
            'status' => 'programada'
        ]);

        $this->command->info('¡Migración masiva a MongoDB completada con éxito!');
    }
}