// Mi perfil: pide mis datos y mis pedidos a la API y deja cambiar la dirección. Usa api() de api.js
const pesos = new Intl.NumberFormat("es-AR", { style: "currency", currency: "ARS", minimumFractionDigits: 0, maximumFractionDigits: 2 });

function avisar(texto, esError = false) {
  const aviso = document.getElementById("aviso");
  aviso.textContent = texto;
  aviso.classList.toggle("error", esError);
}

// Dibuja la tabla de pedidos: un renglón por pedido, con sus productos
function dibujarPedidos(pedidos) {
  const tabla = document.getElementById("tabla-pedidos");
  tabla.replaceChildren();
  const total = pedidos.reduce((suma, pedido) => suma + Number(pedido.total), 0);
  document.getElementById("resumen-pedidos").textContent = pedidos.length
    ? `${pedidos.length} ${pedidos.length === 1 ? "pedido" : "pedidos"} · Total: ${pesos.format(total)}`
    : "Todavía no hiciste ningún pedido.";
  if (!pedidos.length) return;
  const titulos = tabla.insertRow();
  ["N°", "Fecha", "Productos", "Total"].forEach(titulo => { titulos.insertCell().textContent = titulo; });
  pedidos.forEach(pedido => {
    const renglon = tabla.insertRow();
    renglon.insertCell().textContent = pedido.id;
    renglon.insertCell().textContent = pedido.fecha.split("-").reverse().join("/");
    renglon.insertCell().textContent = pedido.productos.map(p => `${p.cantidad} × ${p.nombre}`).join(", ");
    renglon.insertCell().textContent = pesos.format(pedido.total);
  });
}

async function cargarPerfil() {
  try {
    const { cuenta, pedidos } = await api("perfil.php");
    document.getElementById("dato-nombre").textContent = `${cuenta.nombre} ${cuenta.apellido}`;
    document.getElementById("dato-dni").textContent = cuenta.dni;
    document.getElementById("dato-email").textContent = cuenta.email;
    document.getElementById("form-direccion").elements.direccion.value = cuenta.direccion;
    dibujarPedidos(pedidos);
  } catch (error) {
    if (error.codigo === 401) return location.href = "ingresar";   // se cerró la sesión
    avisar(error.message, true);
  }
}

// Cambiar la dirección
document.getElementById("form-direccion").addEventListener("submit", async evento => {
  evento.preventDefault();
  const boton = evento.target.querySelector("button");
  boton.disabled = true;
  try {
    const respuesta = await api("perfil.php", "PUT", { direccion: evento.target.elements.direccion.value });
    avisar(respuesta.mensaje);
  } catch (error) {
    if (error.codigo === 401) return location.href = "ingresar";
    avisar(error.message, true);
  }
  boton.disabled = false;
});

cargarPerfil();
