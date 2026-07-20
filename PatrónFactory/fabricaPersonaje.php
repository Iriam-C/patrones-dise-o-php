<?php

require_once "esqueleto.php";
require_once "zombi.php";

class FabricaPersonajes
{
    public static function crearPersonaje($nivel)
    {
        if ($nivel == "facil") {
            return new Esqueleto();
        } elseif ($nivel == "dificil") {
            return new Zombi();
        } else {
            echo "Nivel no válido.";
        }
    }
}