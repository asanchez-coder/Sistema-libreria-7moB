// api.js: el ÚNICO archivo del frontend que habla con el backend.
// Todos los demás scripts piden y guardan datos llamando a api().
// Ejemplos: api("tienda.php")   api("login.php", "POST", { email, clave })   api("reportes.php?tipo=stock")

let codigoCsrf = "";   // código secreto de la sesión (protección CSRF): lo da backend/sesion.php

async function api(archivo, metodo = "GET", datos = null) {
  // Los pedidos que cambian datos llevan el código secreto: si todavía no lo tenemos, se lo pedimos a la API
  if (metodo !== "GET" && !codigoCsrf) await api("sesion.php");

  let respuesta;
  try {
    respuesta = await fetch("backend/" + archivo, {
      method: metodo,
      headers: { "Content-Type": "application/json", "X-CSRF-Token": codigoCsrf },
      body: datos ? JSON.stringify(datos) : null
    });
  } catch {
    // Error 1: no llegó al servidor
    throw new Error("No se pudo conectar con el servidor. Fijate que Apache esté prendido en XAMPP.");
  }
  const texto = await respuesta.text();
  let resultado;
  try {
    resultado = JSON.parse(texto);
  } catch {
    // Error 2: el servidor no contestó en JSON (por ejemplo, el aviso de conn.php cuando MySQL está apagado)
    const esAviso = texto && !texto.trim().startsWith("<") && texto.length < 300;
    throw new Error(esAviso ? texto : `El servidor respondió con un error (${respuesta.status}). Probá de nuevo.`);
  }
  if (!respuesta.ok) {
    // Error 3: la API avisó que algo estaba mal (datos, permisos, stock...)
    const error = new Error(resultado.mensaje || "Hubo un error.");
    error.codigo = respuesta.status;
    throw error;
  }
  if (resultado && resultado.csrf) codigoCsrf = resultado.csrf;   // lo guarda cuando viene de sesion.php
  return resultado;
}
