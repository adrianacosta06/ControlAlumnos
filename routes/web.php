<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Calificacion;
use App\Models\Alumno;

// 🚀 Redirección automática al Login de Filament al entrar a localhost
Route::get('/', function () {
    return redirect()->route('filament.admin.auth.login');
});

// 🖨️ Ruta para que el ALUMNO imprima TODAS sus calificaciones juntas
Route::get('/alumno/boleta-imprimir', function () {
    $user = Auth::user();
    
    // Verificación de seguridad básica
    if (!$user || !$user->hasRole('alumno')) {
        abort(403, 'Acceso no autorizado.');
    }

    $alumno = $user->alumno;
    
    if (!$alumno) {
        abort(404, 'No se encontraron datos de alumno para este usuario.');
    }

    // Obtenemos todas sus calificaciones junto con las materias vinculadas
    $calificaciones = Calificacion::with('materia')
        ->where('alumno_id', $alumno->id)
        ->get();

    return view('alumno.boleta', compact('alumno', 'user', 'calificaciones'));
})->name('alumno.boleta.imprimir')->middleware(['auth']);

// 🖨️ NUEVA: Ruta para que el ADMIN/MAESTRO imprima la boleta completa desde una calificación en Filament
Route::get('/alumno/boleta-imprimir/{calificacion}', function (Calificacion $calificacion) {
    $user = Auth::user();
    
    // Verificación de seguridad: Permitir solo a administradores, super-admins o maestros
    if (!$user || !$user->hasAnyRole(['super-admin', 'superadmin', 'admin', 'maestro', 'profesor'])) {
        abort(403, 'Acceso no autorizado.');
    }

    // 🎯 Obtenemos el alumno completo dueño de esa calificación específica
    $alumno = Alumno::with('user')->find($calificacion->alumno_id);

    if (!$alumno) {
        abort(404, 'El alumno asociado a esta calificación no existe.');
    }

    // 🎯 En lugar de mandar solo una, mandamos TODAS las calificaciones del alumno para que la tabla no salga vacía
    $calificaciones = Calificacion::with('materia')
        ->where('alumno_id', $alumno->id)
        ->get();

    return view('alumno.boleta', compact('alumno', 'user', 'calificaciones'));
})->name('alumno.boleta.print')->middleware(['auth']);