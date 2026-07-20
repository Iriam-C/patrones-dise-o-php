<?php

require_once "estrategiaSalida.php";

class Txt implements estrategiaSalida
{
    public function mostrarMensaje($mensaje)
    {
        file_put_contents("salida.txt", $mensaje);
        echo "Mensaje guardado en salida.txt";
    }
}