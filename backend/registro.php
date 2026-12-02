<?php
// Crear cuenta: api("registro.php", "POST", { dni, nombre, apellido, email, direccion, clave })
require __DIR__ . "/comun.php";
permitir("POST");

$dni       = dni();
$nombre    = nombre("nombre");
$apellido  = nombre("apellido");
$email     = email();
$direccion = texto("direccion", 150);
$clave     = claveHasheada();

// No se manda el rol: la base pone 'usuario'. Para que sea administrador hay que cambiarlo en la base.
// Si el DNI o el email ya existen, la base no deja guardarlo (UNIQUE) y comun.php avisa.
consultar("INSERT INTO CLIENTE (dni, nombre, apellido, email, direccion, clave) VALUES (?, ?, ?, ?, ?, ?)", [$dni, $nombre, $apellido, $email, $direccion, $clave]);
iniciarSesion($conexion->insert_id);   // queda adentro sin tener que ingresar de nuevo
responder(200, usuarioActual());
