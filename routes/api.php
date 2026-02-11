<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Utility\UserInfoController;
use App\Http\Controllers\Person\PersonController;
use App\Http\Controllers\PersonVirtual\PersonVirtualController;
use App\Http\Controllers\StudenPerson\StudentPersonController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\WorkerPerson\WorkerPersonController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('managemt')->group(function () {
    Route::get('users', [UserInfoController::class, 'index']);
    Route::post('users', [UserInfoController::class, 'store']);
    Route::get('users/{user}', [UserInfoController::class, 'show']);
    Route::put('users/{user}', [UserInfoController::class, 'update']);
    Route::patch('users/{user}', [UserInfoController::class, 'update']);
    Route::delete('users/{user}', [UserInfoController::class, 'destroy']);
});
// Rutas para gestión de personas
Route::prefix('global/config')->group(function () {
    Route::get('person', [PersonController::class, 'index']);            // Listar todas las personas
    Route::get('person/{id}', [PersonController::class, 'show']);         // Obtener persona por ID
    Route::post('person', [PersonController::class, 'store']);           // Crear persona (con correo opcional)
    Route::put('person/{person}', [PersonController::class, 'update']);   // Actualizar persona
    Route::patch('person/{person}', [PersonController::class, 'update']); // Actualizar (parcial)
    Route::delete('person/{person}', [PersonController::class, 'destroy']); // Eliminar persona + correos + usuario
});

// Rutas para gestión de correos virtuales
Route::prefix('global/config')->group(function () {
    Route::get('persona_virtual', [PersonVirtualController::class, 'index']);            // Listar todos los correos virtuales
    Route::get('persona_virtual/{id}', [PersonVirtualController::class, 'show']);         // Obtener correo virtual por ID
    Route::post('persona_virtual', [PersonVirtualController::class, 'store']);           // Crear nuevo correo virtual
    Route::put('persona_virtual/{persona_virtual}', [PersonVirtualController::class, 'update']); // Actualizar correo virtual
    Route::patch('persona_virtual/{persona_virtual}', [PersonVirtualController::class, 'update']); // Actualizar parcial
    Route::delete('persona_virtual/{persona_virtual}', [PersonVirtualController::class, 'destroy']); // Eliminar correo virtual
});

// Rutas para gestión de alumnos
Route::prefix('global/config')->group(function () {
    Route::get('student-persons', [StudentPersonController::class, 'index']);
    Route::post('student-persons', [StudentPersonController::class, 'store']);
    Route::get('student-persons/{student}', [StudentPersonController::class, 'show']);
    Route::put('student-persons/{student}', [StudentPersonController::class, 'update']);
    Route::patch('student-persons/{student}', [StudentPersonController::class, 'update']);
    Route::delete('student-persons/{student}', [StudentPersonController::class, 'destroy']);
});
 // Rutas para Gestión persona trabajador
 // Rutas para gestión de trabajadores
Route::prefix('global/config')->group(function () {
    Route::get('worker-person', [WorkerPersonController::class, 'index']);
    Route::post('worker-person', [WorkerPersonController::class, 'store']);
    Route::get('worker-person/{trabajador}', [WorkerPersonController::class, 'show']);
    Route::put('worker-person/{trabajador}', [WorkerPersonController::class, 'update']);
    Route::patch('worker-person/{trabajador}', [WorkerPersonController::class, 'update']);
    Route::delete('worker-person/{trabajador}', [WorkerPersonController::class, 'destroy']);
});


//  AUTENTICACIÓN
Route::prefix('config/auth')->group(function () {
    // Login con Google
    Route::get('google/redirect', [AuthController::class, 'redirectToGoogle']);
    Route::get('google/callback', [AuthController::class, 'handleGoogleCallback']);

    // Guardar contraseña personalizada en caché
    Route::post('set-password', [AuthController::class, 'setPassword']);

    // Iniciar sesión con correo + contraseña (valida contra caché)
    Route::post('login-password', [AuthController::class, 'loginWithPassword']);
    // Recuperar contraseña (envía correo con enlace para crear clave)
    Route::post('forgot-password', [AuthController::class, 'reenviarLinkCrearClave']);

});



// RUTAS PROTEGIDAS (Aquí se pide el Token)
Route::middleware('auth:api')->group(function () {
    // Esta ruta queda como: http://localhost:5018/api/config/auth/me
    Route::get('config/auth/me', [AuthController::class, 'me']);
});
