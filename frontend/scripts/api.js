// Llama a un archivo PHP de la carpeta backend y devuelve lo que responde (JSON).
// Si algo sale mal, lanza un error con un mensaje para mostrar.
// Ejemplos: api("tienda.php")   api("login.php", "POST", { dni, clave })   api("reportes.php?tipo=stock")
async function api(archivo, metodo = "GET", datos = null) {
  let respuesta;
  try {
    respuesta = await fetch("backend/" + archivo, {
      method: metodo,
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-Token": document.body.dataset.csrf   // código secreto de la sesión (protección CSRF)
      },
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
  return resultado;
}
