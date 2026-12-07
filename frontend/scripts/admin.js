// Panel de administración: todo se lee y se guarda llamando a la API con la función api() de api.js
// (admin.php ya revisó que la cuenta sea de administrador antes de mostrar esta página)
const pesos = new Intl.NumberFormat("es-AR", { style: "currency", currency: "ARS", minimumFractionDigits: 0, maximumFractionDigits: 2 });

// Columnas de la tabla de cada pantalla: dato que manda la API => título que se muestra
const columnas = {
  productos: { id: "N°", nombre: "Producto", categoria: "Categoría", precio: "Precio", stock: "Stock", activo: "Estado" },
  clientes: { id: "N°", dni: "DNI", apellido: "Apellido", nombre: "Nombre", email: "Email", direccion: "Dirección", rol: "Rol" },
  ventas: { id: "N°", fecha: "Fecha", cliente: "Cliente", dni: "DNI", empleado: "Vendió", total: "Total" },
  stock: { nombre: "Producto", categoria: "Categoría", stock: "Stock", stock_minimo: "Mínimo", estado: "Estado" }
};
let filas = [];   // lo último que mandó la API para la pantalla abierta

function avisar(texto, esError = false) {
  const aviso = document.getElementById("aviso");
  aviso.textContent = texto;
  aviso.classList.toggle("error", esError);
}

// Ejecuta una acción y, si la API responde con un error, lo muestra
async function intentar(accion) {
  try {
    await accion();
  } catch (error) {
    if (error.codigo === 401 || error.codigo === 403) {   // se cerró la sesión o la cuenta ya no es admin
      alert(error.message);
      return location.reload();                           // admin.php decide adónde ir
    }
    avisar(error.message, true);
  }
}

// Muestra una sola pantalla y esconde las demás
function mostrar(pantalla) {
  document.querySelectorAll("main section").forEach(seccion => { seccion.hidden = seccion.id !== pantalla; });
  avisar("");
}

// ===== Tablas =====
function textoCelda(dato, fila) {
  if (dato === "precio" || dato === "total") return pesos.format(fila[dato]);
  if (dato === "fecha") return fila.fecha.split("-").reverse().join("/");
  if (dato === "activo") return Number(fila.activo) ? "En venta" : "De baja";
  if (dato === "estado") return Number(fila.stock) <= Number(fila.stock_minimo) ? "Reponer" : "Bien";
  return fila[dato];
}

function dibujarTabla(pantalla) {
  const tabla = document.querySelector(`#${pantalla} .tabla`);
  const esAbm = Boolean(document.querySelector(`[data-abm="${pantalla}"]`));
  tabla.replaceChildren();
  const titulos = tabla.insertRow();
  Object.values(columnas[pantalla]).forEach(titulo => { titulos.insertCell().textContent = titulo; });
  if (esAbm) titulos.insertCell();
  filas.forEach((fila, numero) => {
    const renglon = tabla.insertRow();
    Object.keys(columnas[pantalla]).forEach(dato => { renglon.insertCell().textContent = textoCelda(dato, fila); });
    if (esAbm) {
      const acciones = renglon.insertCell();
      const deBaja = pantalla === "productos" && !Number(fila.activo);
      acciones.append(crearBoton("Modificar", "modificar", numero));
      acciones.append(crearBoton(pantalla !== "productos" ? "Borrar" : deBaja ? "Dar de alta" : "Dar de baja", deBaja ? "PATCH" : "DELETE", numero));
    }
  });
}

function crearBoton(texto, accion, numero) {
  const boton = document.createElement("button");
  boton.type = "button";
  boton.textContent = texto;
  boton.dataset.accion = accion;
  boton.dataset.fila = numero;
  return boton;
}

// ===== Cargar una pantalla: pide los datos a la API y dibuja la tabla =====
async function cargar(pantalla) {
  // ABM: productos.php o clientes.php.   Reportes: reportes.php?tipo=ventas&desde=...&hasta=...
  const filtro = document.querySelector(`[data-reporte="${pantalla}"]`);
  const archivo = filtro ? `reportes.php?tipo=${pantalla}&${new URLSearchParams(new FormData(filtro))}` : `${pantalla}.php`;
  filas = await api(archivo);
  dibujarTabla(pantalla);
  const resumen = document.querySelector(`#${pantalla} .resumen`);
  if (pantalla === "ventas") resumen.textContent = `${filas.length} ventas · Total: ${pesos.format(filas.reduce((suma, fila) => suma + Number(fila.total), 0))}`;
  if (pantalla === "stock") resumen.textContent = `${filas.length} productos · ${filas.reduce((suma, fila) => suma + Number(fila.stock), 0)} unidades`;
}

async function abrir(pantalla) {
  mostrar(pantalla);
  await cargar(pantalla);
}

// ===== Menú y filtros =====
document.querySelectorAll("[data-ir]").forEach(boton => {
  boton.addEventListener("click", () => intentar(() => abrir(boton.dataset.ir)));
});

document.querySelectorAll("[data-reporte]").forEach(formulario => {
  formulario.addEventListener("submit", evento => {
    evento.preventDefault();
    avisar("");
    intentar(() => cargar(formulario.dataset.reporte));
  });
});

// ===== ABM: guardar, modificar, borrar o dar de baja y de alta =====
document.querySelectorAll("[data-abm]").forEach(formulario => {
  const pantalla = formulario.dataset.abm;

  formulario.addEventListener("reset", () => { formulario.elements.id.value = ""; });

  formulario.addEventListener("submit", evento => {
    evento.preventDefault();
    intentar(async () => {
      const datos = Object.fromEntries(new FormData(formulario));
      const respuesta = await api(pantalla + ".php", datos.id ? "PUT" : "POST", datos);   // con id modifica, sin id agrega
      formulario.reset();
      await cargar(pantalla);
      avisar(respuesta.mensaje);
    });
  });

  document.querySelector(`#${pantalla} .tabla`).addEventListener("click", evento => {
    const boton = evento.target.closest("button");
    if (!boton) return;
    const fila = filas[boton.dataset.fila];
    if (boton.dataset.accion === "modificar") {
      formulario.reset();
      Object.entries(fila).forEach(([dato, valor]) => { if (formulario.elements[dato]) formulario.elements[dato].value = valor ?? ""; });
      avisar("Modificando el N° " + fila.id);
      formulario.scrollIntoView({ behavior: "smooth", block: "center" });
    } else if (confirm(`¿${boton.textContent}: ${fila.nombre}${fila.apellido ? " " + fila.apellido : ""}?`)) {
      intentar(async () => {
        const respuesta = await api(pantalla + ".php", boton.dataset.accion, { id: fila.id });
        formulario.reset();
        await cargar(pantalla);
        avisar(respuesta.mensaje);
      });
    }
  });
});

// ===== Al abrir la página =====
document.querySelectorAll("[data-categorias]").forEach(lista => {
  window.DATOS_CATALOGO.categorias.forEach(categoria => lista.append(new Option(categoria.nombre)));
});
// Espera a que cuenta.js le pregunte a la API quién ingresó: el panel solo se muestra a un administrador
sesionLista.then(cuenta => {
  if (!cuenta) return;                                   // nadie ingresó: cuenta.js ya lo manda a ingresar
  if (cuenta.rol !== "admin") {                          // usuario común: no ve el panel
    document.getElementById("sin-permiso").hidden = false;
    return;
  }
  document.getElementById("menu-panel").hidden = false;
  document.getElementById("contenido").hidden = false;
  intentar(() => abrir("productos"));
});
