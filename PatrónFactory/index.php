<?php

require_once "fabricaPersonaje.php";

// Personaje fácil
$personaje1 = FabricaPersonajes::crearPersonaje("facil");

echo "<h2>Personaje Fácil</h2>";
echo $personaje1->atacar();
echo "<br>";
echo $personaje1->velocidad();

echo "<hr>";

// Personaje difícil
$personaje2 = FabricaPersonajes::crearPersonaje("dificil");

echo "<h2>Personaje Difícil</h2>";
echo $personaje2->atacar();
echo "<br>";
echo $personaje2->velocidad();
