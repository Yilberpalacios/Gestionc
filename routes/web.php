<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PatientController; // Añadido para la gestión de pacientes
use App\Http\Controllers\PatientPortalController;

/*
|--------------------------------------------------------------------------
| 1. PORTAL PÚBLICO (PACIENTES)
|--------------------------------------------------------------------------
*/

Route::get('/', function () { 
    // Obtenemos las especialidades únicas de los médicos registrados para mostrarlas en el inicio
    $specialties = \App\Models\User::where('role', 'Médico')
        ->whereNotNull('specialty')
        ->get()
        ->pluck('specialty')
        ->unique();
    
    return view('welcome', compact('specialties')); 
})->name('home');

// Solicitud de Citas
Route::get('/solicitar-cita', function() { 
    return view('public.request_appointment'); 
})->name('appointment.request');

Route::post('/solicitar-cita', [PatientPortalController::class, 'storeRequest'])->name('appointment.store');

// Consulta de Citas (Cédula)
Route::post('/mis-citas', [PatientPortalController::class, 'checkCitas'])->name('patient.check');
// Nueva ruta para ver resultados después de guardar o acceso directo
Route::get('/mis-citas/{cedula}', [PatientPortalController::class, 'showResults'])->name('patient.results');


/*
|--------------------------------------------------------------------------
| 2. SISTEMA DE ACCESO (STAFF)
|--------------------------------------------------------------------------
*/

Route::get('/login', function () { 
    return view('auth.login'); 
})->name('login');

Route::post('/login', [AuthController::class, 'loginWeb'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| 3. PANEL ADMINISTRATIVO (PROTEGIDO)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // --- GESTIÓN DE PERSONAL (CRUD) ---
    Route::prefix('admin/users')->group(function () {
        Route::get('/', [AdminController::class, 'usersIndex'])->name('admin.users.index');
        Route::post('/', [AdminController::class, 'userStore'])->name('admin.users.store');
        
        // Rutas con ID al final para evitar conflictos
        Route::put('/{id}', [AdminController::class, 'userUpdate'])->name('admin.users.update');
        Route::delete('/{id}', [AdminController::class, 'userDelete'])->name('admin.users.delete');
    });

    // --- GESTIÓN DE CITAS (ORDEN CORREGIDO) ---
    Route::prefix('admin/appointments')->group(function () {
        
        // Primero las rutas fijas (GET)
        Route::get('/all', [AdminController::class, 'appointmentsIndex'])->name('admin.appointments.all');
        Route::get('/pending', [AppointmentController::class, 'pending'])->name('web.appointments.pending');
        
        // Agenda Médica (Citas confirmadas) - Esta ruta es para el panel del Médico y la Agenda Global
        Route::get('/agenda', [AppointmentController::class, 'index'])->name('web.appointments.index');
        
        // Rutas con parámetros (ID) al final
        Route::patch('/{id}/approve', [AppointmentController::class, 'approve'])->name('web.appointments.approve');
        Route::delete('/delete/{id}', [AppointmentController::class, 'destroy'])->name('web.appointments.delete'); // Corregido para evitar conflictos
    });
    
    // --- AUDITORÍA Y PACIENTES ---
    Route::get('/admin/audit', [AdminController::class, 'auditIndex'])->name('admin.audit.index');
    Route::get('/admin/patients', [PatientController::class, 'index'])->name('web.patients.index'); // Apunta al PatientController

});