<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /*Se utliza el método invoke debido a que esta clase solo tiene un método. Esto se hace para no tener que escribir el nombre del método
    en el web.php, de esta manera tan solo tendrías que escribir el nombre de la clase y este método se ejecuta solo.
    */
    //Página principal del proyecto.
    public function __invoke()
    {
        return view('home');
    }

/*public function index(){
        return "Mensaje de la página principal desde el controlador";
    }*/
}
