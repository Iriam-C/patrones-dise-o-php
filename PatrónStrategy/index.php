<?php

require_once "contexto.php";
require_once "consola.php";
require_once "json.php";
require_once "txt.php";

echo "<h2>Salida por Consola</h2>";

$salida = new Contexto(new Consola());
$salida->ejecutar("Hola desde Strategy.");

echo "<hr>";

echo "<h2>Salida en JSON</h2>";

$salida = new Contexto(new Json());
$salida->ejecutar("Hola desde Strategy.");

echo "<hr>";

echo "<h2>Salida en TXT</h2>";

$salida = new Contexto(new Txt());
$salida->ejecutar("Hola desde Strategy.");
