<?php

require_once "personaje.php";

class Esqueleto implements Personaje
{
    public function atacar()
    {
        return "El Esqueleto dispara una flecha.";
    }

    public function velocidad()
    {
        return "Velocidad: Media";
    }
}