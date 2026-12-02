<?php
// Ingresar con email y contraseña: api("login.php", "POST", { email, clave })
require __DIR__ . "/comun.php";
permitir("POST");

$email   = email();
$clave   = is_string($datos["clave"] ?? null) ? trim($datos["clave"]) : "";
$usuario = consultar("SELECT id_cliente, clave FROM CLIENTE WHERE email = ?", [$email])[0] ?? null;

if (!$usuario || !password_verify($clave, $usuario["clave"])) {   // compara con el hash guardado en la base
    sleep(1);                                                      // frena a quien prueba muchas contraseñas
    fallar("El email o la contraseña no son correctos.", 401);
}
iniciarSesion($usuario["id_cliente"]);
responder(200, usuarioActual());
