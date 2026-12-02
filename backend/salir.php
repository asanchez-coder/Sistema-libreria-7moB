<?php
// Cerrar sesión: api("salir.php", "POST")
require __DIR__ . "/comun.php";
permitir("POST");

$_SESSION = [];
session_destroy();
responder(200, ["mensaje" => "Cerraste la sesión."]);
