<?php

require_once "estrategiaSalida.php";

class Json implements estrategiaSalida
{
    public function mostrarMensaje($mensaje)
    {
        echo json_encode([
            "mensaje" => $mensaje
        ]);
    }
}