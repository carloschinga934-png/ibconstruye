<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class HomeController extends Controller
{

    public function index()
    {
        $data = [
            'renderBody' => view('Home/Index')
        ];

        // return view('Shared/_Layout', $data);
        return view('Shared._Layout', $data);
    }
    /*
    public function contacto()
    {
        $data = [
            'renderBody' => view('Contacto/contacto')
        ];

        return view('Shared/_Layout', $data);
    }*/

    public function getPersonas() {
        $data = [
            'renderBody' => view('Forms/contacto-personas')
        ];
        // return view('Shared/_Layout', $data);
        return view('Shared._Layout', $data);
    }

    public function getEmpresa() {
        $data = [
            'renderBody' => view('Forms/contacto-empresa')
        ];
        // return view('Shared/_Layout', $data);
        return view('Shared._Layout', $data);
    }
}
