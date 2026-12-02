// Cuenta: ingresar, crear cuenta y salir. Usa la función api() de api.js

// Ingresar y Crear cuenta: mandan el formulario a la API y, si sale bien, entran a la página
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

// Salir: cierra la sesión y vuelve a la tienda
const botonSalir = document.getElementById("salir");
if (botonSalir) {
  botonSalir.addEventListener("click", async () => {
    try {
      await api("salir.php", "POST");
      location.href = "inicio";
    } catch (error) {
      alert(error.message);
    }
  });
}
