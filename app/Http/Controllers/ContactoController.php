<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ContactoController extends Controller
{
    public function enviarFormularioPersona(Request $request)
    {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'nombresPersona' => 'required|string|max:255',
            'celularPersona' => 'required|regex:/^9\d{8}$/',
            'emailPersona' => 'required|email',
            'departamentoPersona' => 'required',
            'provinciaPersona' => 'required',
            'distritoPersona' => 'required',
            'servicioPersona' => 'required',
            'messagePersona' => 'required',
        ]);

        // Preparar el contenido del correo
        $fecha = '<strong>Fecha: </strong>' . (new \DateTime("now", new \DateTimeZone('America/Lima')))->format('d-m-Y H:i:s') . "<br>";
        $contenidoCorreo = $fecha . "<br>";
        $contenidoCorreo .= '<strong>Nombres: </strong>' . $request->input('nombresPersona') . "<br>";
        $contenidoCorreo .= '<strong>Celular: </strong>' . $request->input('celularPersona') . "<br>";
        $contenidoCorreo .= '<strong>Correo: </strong>' . $request->input('emailPersona') . "<br>";
        $contenidoCorreo .= '<strong>Departamento: </strong>' . $request->input('departamentoPersona') . "<br>";
        $contenidoCorreo .= '<strong>Provincia: </strong>' . $request->input('provinciaPersona') . "<br>";
        $contenidoCorreo .= '<strong>Distrito: </strong>' . $request->input('distritoPersona') . "<br>";
        $contenidoCorreo .= '<strong>Servicio: </strong>' . $request->input('servicioPersona') . "<br>";
        $contenidoCorreo .= '<strong>Mensaje: </strong>' . $request->input('messagePersona') . "<br>";

        try {
            // Enviar el correo electrónico
            $mail = new PHPMailer(true);
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->CharSet = 'UTF-8';
            $mail->Host = config('mail.mailers.smtp.host');
            $mail->SMTPAuth = true;
            $mail->Username = config('mail.mailers.smtp.username');
            $mail->Password = config('mail.mailers.smtp.password');
            $mail->SMTPSecure = config('mail.mailers.smtp.encryption');
            $mail->Port = config('mail.mailers.smtp.port');

            // Destinatario y remitente
            $mail->setFrom(config('mail.from.address'), config('mail.from.name'));
            $mail->addAddress($request->input('emailPersona')); // Cambiar esto al campo de correo electrónico del formulario

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'FORM.IBCONSTRUYE Personas ' . $request->input('nombresPersona');
            $mail->Body = $contenidoCorreo;

            // Enviar el correo
            $mail->send();

            // Retornar una respuesta de éxito
            return response()->json([
                'status' => 'success',
                'message' => 'El formulario se ha enviado correctamente.',
            ], 200);
        } catch (\Exception $e) {
            // Si algo falla, se captura la excepción y se maneja el error
            return response()->json([
                'status' => 'error',
                'message' => 'Hubo un problema al enviar el correo: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function enviarFormularioEmpresa(Request $request)
    {
        $validatedData = $request->validate([
            'nombreEmpresa' => 'required|string|max:255',
            'rubro' => 'required|string|max:255',
            'ruc' => 'required|regex:/^2\d{10}$/',
            'cargo' => 'required|string|max:255',
            'emailEmpresa' => 'required|email',
            'tipoServicio' => 'required|string',
            'celularEmpresa' => 'required|regex:/^9\d{8}$/',
            'departamentoPersona' => 'required',
            'provinciaPersona' => 'required',
            'distritoPersona' => 'required',
            'mensajeEmpresa' => 'required',
        ]);


        $fecha = '<strong>Fecha: </strong>' . (new \DateTime("now", new \DateTimeZone('America/Lima')))->format('d-m-Y H:i:s') . "<br>";
        $contenidoCorreo = $fecha . "<br>";

        $contenidoCorreo .= '<strong>Empresa: </strong>' . $request->input('nombreEmpresa') . "<br>";
        $contenidoCorreo .= '<strong>Rubro: </strong>' . $request->input('rubro') . "<br>";
        $contenidoCorreo .= '<strong>RUC: </strong>' . $request->input('ruc') . "<br>";
        $contenidoCorreo .= '<strong>Cargo: </strong>' . $request->input('cargo') . "<br>";
        $contenidoCorreo .= '<strong>Email: </strong>' . $request->input('emailEmpresa') . "<br>";
        $contenidoCorreo .= '<strong>Tipo de servicio: </strong>' . $request->input('tipoServicio') . "<br>";
        $contenidoCorreo .= '<strong>Celular: </strong>' . $request->input('celularEmpresa') . "<br>";
        $contenidoCorreo .= '<strong>Telefono: </strong>' . $request->input('telefonoEmpresa') . "<br>";
        $contenidoCorreo .= '<strong>Departamento: </strong>' . $request->input('departamentoPersona') . "<br>";
        $contenidoCorreo .= '<strong>Provincia: </strong>' . $request->input('provinciaPersona') . "<br>";
        $contenidoCorreo .= '<strong>Distrito: </strong>' . $request->input('distritoPersona') . "<br>";
        $contenidoCorreo .= '<strong>Mensaje: </strong>' . $request->input('mensajeEmpresa') . "<br>";

        try {

            // Enviar el correo electrónico
            $mail = new PHPMailer(true);
            // Configuración del servidor SMTP
            $mail->isSMTP();
            $mail->Host = config('mail.mailers.smtp.host');
            $mail->SMTPAuth = true;
            $mail->Username = config('mail.mailers.smtp.username');
            $mail->Password = config('mail.mailers.smtp.password');
            $mail->SMTPSecure = config('mail.mailers.smtp.encryption');
            $mail->Port = config('mail.mailers.smtp.port');

            // Destinatario y remitente
            $mail->setFrom(config('mail.from.address'), config('mail.from.name'));
            $mail->addAddress($request->input('emailEmpresa')); // Cambiar esto al campo de correo electrónico del formulario

            // Contenido del correo
            $mail->isHTML(true);
            $mail->Subject = 'FORM.IBCONSTRUYE Empresa ' . $request->input('nombreEmpresa');
            $mail->Body = $contenidoCorreo;

            // Enviar el correo
            $mail->send();

            // Retornar una respuesta de éxito
            return response()->json([
                'status' => 'success',
                'message' => 'El formulario se ha enviado correctamente.',
            ], 200);
        } catch (\Exception $e) {
            // Si algo falla, se captura la excepción y se maneja el error
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
