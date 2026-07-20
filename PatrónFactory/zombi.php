<?php

require_once "personaje.php";

class Zombi implements Personaje
{
    public function atacar()
    {
        return "El Zombi muerde al enemigo.";
    }

    public function velocidad()
    {
        return "Velocidad: Lenta";
    }
}