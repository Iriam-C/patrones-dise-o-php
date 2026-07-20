<?php

require_once "estrategiaSalida.php";

class Contexto
{
    private $estrategia;

    public function __construct(estrategiaSalida $estrategia)
    {
        $this->estrategia = $estrategia;
    }

    public function ejecutar($mensaje)
    {
        $this->estrategia->mostrarMensaje($mensaje);
    }
}