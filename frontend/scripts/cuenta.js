// Cuenta: quién ingresó, ingresar, crear cuenta y salir. Usa la función api() de api.js
const paginaActual = document.body.dataset.pagina;   // inicio, ingresar, registro, perfil o admin

// ===== Al abrir cualquier página: le pregunta a la API quién ingresó y arma el encabezado =====
// sesionLista queda guardada para que otros scripts (admin.js, perfil.js) esperen la respuesta
const sesionLista = api("sesion.php")
  .then(({ cuenta }) => {
    document.querySelectorAll("[data-con-cuenta]").forEach(nodo => { nodo.hidden = !cuenta; });
    document.querySelectorAll("[data-sin-cuenta]").forEach(nodo => { nodo.hidden = Boolean(cuenta); });
    document.querySelectorAll("[data-solo-admin]").forEach(nodo => { nodo.hidden = cuenta?.rol !== "admin"; });
    if (cuenta) {
      document.querySelectorAll("[data-saludo]").forEach(nodo => { nodo.textContent = "Hola, " + cuenta.nombre.split(" ")[0]; });
      document.querySelectorAll("[data-nombre-completo]").forEach(nodo => { nodo.textContent = `${cuenta.nombre} ${cuenta.apellido}`; });
      document.querySelectorAll("[data-dni]").forEach(nodo => { nodo.textContent = cuenta.dni; });
    }
    // Páginas que necesitan cuenta (o que no tienen sentido con cuenta)
    if (!cuenta && (paginaActual === "perfil" || paginaActual === "admin")) location.href = "ingresar";
    if (cuenta && (paginaActual === "ingresar" || paginaActual === "registro")) location.href = "inicio";
    return cuenta;
  })
  .catch(error => {
    if (paginaActual !== "inicio") alert(error.message);   // en la tienda ya avisa productos.js
    return null;
  });

// ===== Ingresar y Crear cuenta: mandan el formulario a la API y, si sale bien, entran a la página =====
document.querySelectorAll("[data-cuenta]").forEach(formulario => {
  formulario.addEventListener("submit", async evento => {
    evento.preventDefault();
    const boton = formulario.querySelector("button");
    const aviso = document.getElementById("aviso");
    boton.disabled = true;   // evita mandar el formulario dos veces
    try {
      const datos = Object.fromEntries(new FormData(formulario));
      const usuario = await api(formulario.dataset.cuenta, "POST", datos);   // login.php o registro.php
      location.href = usuario.rol === "admin" ? "admin" : "inicio";          // los administradores van al panel
    } catch (error) {
      aviso.textContent = error.message;
      boton.disabled = false;
    }
  });
});

// ===== Salir: cierra la sesión, vacía el carrito y vuelve a la tienda =====
const botonSalir = document.getElementById("salir");
if (botonSalir) {
  botonSalir.addEventListener("click", async () => {
    try {
      await api("salir.php", "POST");
      localStorage.removeItem("alomer-carrito-v1");   // el carrito no queda guardado para el próximo que use la compu
      location.href = "inicio";
    } catch (error) {
      alert(error.message);
    }
  });
}
