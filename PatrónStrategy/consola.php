<?php

require_once "estrategiaSalida.php";

class Consola implements estrategiaSalida
{
    public function mostrarMensaje($mensaje)
    {
        echo $mensaje;
    }
}