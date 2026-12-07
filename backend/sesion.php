<?php
// Sesión: api("sesion.php") devuelve quién ingresó (o null) y el código secreto CSRF.
// Todas las páginas la piden al abrirse (cuenta.js) para armar el menú y saber si pueden mostrarse.
require __DIR__ . "/comun.php";
permitir("GET");

responder(200, ["cuenta" => usuarioActual(), "csrf" => $_SESSION["csrf"]]);
