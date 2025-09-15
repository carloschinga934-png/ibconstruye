<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\ChatbotIbconstruyeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [HomeController::class, 'index'])->name('inicio');
//Route::get('contacto', [HomeController::class, 'contacto']);
//Route::post('enviar-form-home-contacto', [HomeController::class, 'enviarFormulario']);

Route::get('contacto-personas', [HomeController::class, 'getPersonas'])->name('contacto-personas');
Route::get('contacto-empresa', [HomeController::class, 'getEmpresa'])->name('contacto-empresa');

Route::post('api/v1/enviar-form-persona-contacto', [ContactoController::class, 'enviarFormularioPersona']);

Route::post('api/v1/enviar-form-empresa-contacto', [ContactoController::class, 'enviarFormularioEmpresa']);
Route::post('/guardar-contacto-ibconstruye', [ChatbotIbconstruyeController::class, 'guardarContactoIbconstruye']);

// Ruta para consultas de servicios (opcional)
Route::post('/consulta-servicio-ibconstruye', [ChatbotIbconstruyeController::class, 'handleServiceInquiry']);

// Si usas BotMan, también agrega:
Route::match(['get', 'post'], '/botman-ibconstruye', [ChatbotIbconstruyeController::class, 'handleBotRequest']);
