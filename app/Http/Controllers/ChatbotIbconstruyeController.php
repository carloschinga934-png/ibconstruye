<?php

namespace App\Http\Controllers;

use App\Models\ContactoIbconstruye;
use Illuminate\Http\Request;
use BotMan\BotMan\BotMan;
use Illuminate\Support\Facades\Log;

class ChatbotIbconstruyeController extends Controller
{
    /**
     * Maneja las interacciones con BotMan
     */
    public function handleBotRequest(BotMan $bot)
    {
        $bot->hears('hola|inicio|empezar', function (BotMan $bot) {
            $bot->reply("¡Hola! Soy CONSTRUCTOR, tu asistente virtual de IBConstruye. ¿En qué proyecto de construcción puedo ayudarte hoy?");
            
            // Pregunta por el tipo de cliente
            $bot->ask("Para brindarte la mejor asesoría en construcción, ¿eres persona natural o representas una empresa?", function ($answer, $bot) {
                $tipoCliente = strtolower($answer->getText());
                $bot->userStorage()->save(['tipo_cliente' => $tipoCliente]);
                
                if (stripos($tipoCliente, 'empresa') !== false || stripos($tipoCliente, 'company') !== false) {
                    // Flujo para empresas
                    $bot->ask("Excelente. Me especializo en proyectos empresariales e industriales. ¿Cuál es el nombre de tu empresa?", function ($answer, $bot) {
                        $empresa = $answer->getText();
                        $bot->userStorage()->save(['empresa' => $empresa]);
                        
                        $bot->ask("¿Y cuál es tu nombre como contacto principal en {$empresa}?", function ($answer, $bot) {
                            $nombre = $answer->getText();
                            $bot->userStorage()->save(['nombre' => $nombre]);
                            
                            $bot->ask("Perfecto, {$nombre}. ¿Cuál es tu número de celular para coordinar una reunión técnica? (debe iniciar con 9 y tener 9 dígitos)", function ($answer, $bot) {
                                $telefono = $answer->getText();
                                
                                if (preg_match('/^9\d{8}$/', $telefono)) {
                                    $bot->userStorage()->save(['telefono' => $telefono]);
                                    $this->saveContactData($bot->userStorage()->all(), 'empresa');
                                    $bot->reply("¡Excelente! Tu información ha sido registrada exitosamente. Un especialista de IBConstruye se pondrá en contacto contigo pronto para asesorarte en tu proyecto empresarial de construcción.");
                                } else {
                                    $bot->reply("Por favor, ingresa un número de celular válido que inicie con 9 y tenga exactamente 9 dígitos.");
                                    $bot->ask("Intenta nuevamente con tu celular:", function ($answer, $bot) {
                                        $telefono = $answer->getText();
                                        if (preg_match('/^9\d{8}$/', $telefono)) {
                                            $bot->userStorage()->save(['telefono' => $telefono]);
                                            $this->saveContactData($bot->userStorage()->all(), 'empresa');
                                            $bot->reply("¡Perfecto! Información registrada correctamente.");
                                        } else {
                                            $bot->reply("Número inválido. Por favor contacta directamente a IBConstruye.");
                                        }
                                    });
                                }
                            });
                        });
                    });
                } else {
                    // Flujo para personas naturales
                    $bot->ask("Perfecto. Veo que buscas servicios de construcción para tu proyecto personal. ¿Cuál es tu nombre completo?", function ($answer, $bot) {
                        $nombre = $answer->getText();
                        $bot->userStorage()->save(['nombre' => $nombre]);
                        
                        $bot->ask("Gracias, {$nombre}. Ahora necesito tu número de celular para que nuestro equipo pueda coordinar la asesoría contigo (debe iniciar con 9 y tener 9 dígitos):", function ($answer, $bot) {
                            $telefono = $answer->getText();
                            
                            if (preg_match('/^9\d{8}$/', $telefono)) {
                                $bot->userStorage()->save(['telefono' => $telefono]);
                                $this->saveContactData($bot->userStorage()->all(), 'natural');
                                $bot->reply("¡Perfecto! Tu información ha sido registrada exitosamente. Un especialista de IBConstruye se pondrá en contacto contigo pronto para asesorarte en tu proyecto de construcción.");
                            } else {
                                $bot->reply("Por favor, ingresa un número de celular válido que inicie con 9 y tenga exactamente 9 dígitos.");
                                $bot->ask("Intenta nuevamente:", function ($answer, $bot) {
                                    $telefono = $answer->getText();
                                    if (preg_match('/^9\d{8}$/', $telefono)) {
                                        $bot->userStorage()->save(['telefono' => $telefono]);
                                        $this->saveContactData($bot->userStorage()->all(), 'natural');
                                        $bot->reply("¡Excelente! Información guardada correctamente.");
                                    } else {
                                        $bot->reply("Número inválido. Por favor contacta directamente a IBConstruye.");
                                    }
                                });
                            }
                        });
                    });
                }
            });
        });

        // Manejo de consultas sobre servicios
        $bot->hears('servicio|servicios|que hacen|construccion', function (BotMan $bot) {
            $bot->reply("🏗️ IBConstruye ofrece los siguientes servicios:\n\n" .
                       "• Construcción de proyectos residenciales, comerciales e industriales\n" .
                       "• Remodelación y renovación de espacios\n" .
                       "• Gerenciamiento integral de proyectos\n" .
                       "• Alquiler de maquinaria especializada\n" .
                       "• Obras por Impuestos\n" .
                       "• Venta y asesoría en construcción\n\n" .
                       "¿Te interesa información específica sobre alguno de estos servicios?");
        });

        // Respuesta por defecto
        $bot->fallback(function (BotMan $bot) {
            $bot->reply("Hola, soy CONSTRUCTOR de IBConstruye. Para comenzar, escribe 'hola' o pregúntame sobre nuestros servicios de construcción.");
        });
    }

    /**
     * Método específico para guardar contactos desde el widget del chatbot
     */
    public function guardarContactoIbconstruye(Request $request)
    {
        try {
            // Validar los datos recibidos
            $rules = [
                'nombre' => 'required|string|max:255',
                'telefono' => 'required|string|regex:/^9[0-9]{8}$/',
                'tipo_cliente' => 'required|in:natural,empresa',
            ];

            // Si es empresa, validar campo empresa
            if ($request->tipo_cliente === 'empresa') {
                $rules['empresa'] = 'required|string|max:255';
            }

            $validatedData = $request->validate($rules);

            // Crear el registro en la base de datos
            $contacto = ContactoIbconstruye::create([
                'nombre' => $validatedData['nombre'],
                'telefono' => $validatedData['telefono'],
                'tipo_cliente' => $validatedData['tipo_cliente'],
                'empresa' => $validatedData['empresa'] ?? null,
                'origen' => 'chatbot_constructor'
            ]);

            // Log para seguimiento
            Log::info('Nuevo contacto IBConstruye registrado', [
                'id' => $contacto->id,
                'nombre' => $contacto->nombre,
                'tipo_cliente' => $contacto->tipo_cliente,
                'origen' => 'chatbot_constructor'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Contacto registrado correctamente en IBConstruye',
                'data' => [
                    'id' => $contacto->id,
                    'nombre' => $contacto->nombre,
                    'tipo_cliente' => $contacto->tipo_cliente_formatted
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Datos inválidos',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error al guardar contacto IBConstruye: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el contacto. Por favor intenta nuevamente.',
                'error' => config('app.debug') ? $e->getMessage() : 'Error interno del servidor'
            ], 500);
        }
    }

    /**
     * Método auxiliar para guardar datos desde BotMan
     */
    private function saveContactData(array $userData, string $tipoCliente)
    {
        try {
            $contacto = ContactoIbconstruye::create([
                'nombre' => $userData['nombre'] ?? '',
                'telefono' => $userData['telefono'] ?? '',
                'tipo_cliente' => $tipoCliente,
                'empresa' => $userData['empresa'] ?? null,
                'origen' => 'botman_constructor'
            ]);

            Log::info('Contacto IBConstruye guardado via BotMan', [
                'id' => $contacto->id,
                'tipo_cliente' => $tipoCliente
            ]);

            return $contacto;

        } catch (\Exception $e) {
            Log::error('Error guardando contacto IBConstruye via BotMan: ' . $e->getMessage(), [
                'userData' => $userData,
                'tipoCliente' => $tipoCliente
            ]);
            return null;
        }
    }

    /**
     * Método para manejar consultas sobre servicios específicos
     */
    public function handleServiceInquiry(Request $request)
    {
        $servicio = strtolower($request->input('servicio', ''));
        
        $servicios = [
            'construccion' => [
                'titulo' => 'Construcción',
                'descripcion' => 'Desarrollo de proyectos residenciales, comerciales e industriales con más de 15 años de experiencia. Contamos con arquitectos, ingenieros y técnicos altamente capacitados.'
            ],
            'remodelacion' => [
                'titulo' => 'Remodelación',
                'descripcion' => 'Servicios de remodelación y renovación para edificaciones industriales y corporativas que requieren modernización o reparación.'
            ],
            'gerenciamiento' => [
                'titulo' => 'Gerenciamiento de Proyectos',
                'descripcion' => 'Gestión integral desde la concepción hasta la finalización del proyecto, optimizando tiempos y costos.'
            ],
            'maquinaria' => [
                'titulo' => 'Alquiler de Maquinaria',
                'descripcion' => 'Amplia variedad de maquinaria nueva y usada que cumple con estándares internacionales de calidad.'
            ],
            'obras_impuestos' => [
                'titulo' => 'Obras por Impuestos',
                'descripcion' => 'Financiamiento y ejecución eficiente de proyectos de inversión pública priorizados por gobiernos subnacionales.'
            ],
            'asesoria' => [
                'titulo' => 'Venta y Asesoría',
                'descripcion' => 'Consultoría especializada en gerencia de proyectos y construcción para diversos tipos de clientes.'
            ]
        ];

        $servicioInfo = $servicios[$servicio] ?? [
            'titulo' => 'Servicio no encontrado',
            'descripcion' => 'Por favor especifica uno de nuestros servicios principales: construcción, remodelación, gerenciamiento, maquinaria, obras por impuestos o asesoría.'
        ];

        return response()->json([
            'success' => true,
            'servicio' => $servicioInfo['titulo'],
            'descripcion' => $servicioInfo['descripcion'],
            'disponible' => isset($servicios[$servicio])
        ]);
    }

    /**
     * Método para obtener estadísticas de contactos (opcional)
     */
    public function getEstadisticas()
    {
        try {
            $stats = [
                'total_contactos' => ContactoIbconstruye::count(),
                'personas_naturales' => ContactoIbconstruye::personasNaturales()->count(),
                'empresas' => ContactoIbconstruye::empresas()->count(),
                'desde_chatbot' => ContactoIbconstruye::origenChatbot()->count(),
                'hoy' => ContactoIbconstruye::whereDate('created_at', today())->count(),
                'esta_semana' => ContactoIbconstruye::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count()
            ];

            return response()->json([
                'success' => true,
                'estadisticas' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas'
            ], 500);
        }
    }
}