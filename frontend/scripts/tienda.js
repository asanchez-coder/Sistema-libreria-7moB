(async () => {
  "use strict";
  await cargarProductos();   // espera los productos de la API antes de armar la página
  const datos = window.DATOS_CATALOGO;
  const formatoPrecio = new Intl.NumberFormat("es-AR", { style: "currency", currency: "ARS", minimumFractionDigits: 0, maximumFractionDigits: 2 });
  const productos = new Map();
  const dialog = document.getElementById("product-dialog");
  const dialogCarrito = document.getElementById("cart-dialog");
  const dialogContacto = document.getElementById("contact-dialog");
  const claveCarrito = "alomer-carrito-v1";
  const listaProductos = datos.categorias.flatMap(categoria => categoria.productos);
  function leerCarrito(valor) { try { return JSON.parse(valor || "[]"); } catch { return []; } }
  let guardado = [];
  try { guardado = leerCarrito(localStorage.getItem(claveCarrito)); } catch { }
  let carrito = window.CarritoAlomer.crear(listaProductos, guardado);
  let temporizadorAviso;
  let ultimoBoton = null;
  const dibujos = {
    dice: '<rect x="4" y="4" width="16" height="16" rx="3"/><circle cx="8" cy="8" r=".8"/><circle cx="16" cy="8" r=".8"/><circle cx="12" cy="12" r=".8"/><circle cx="8" cy="16" r=".8"/><circle cx="16" cy="16" r=".8"/>',
    sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5M17.5 17.5 19 19M5 19l1.5-1.5M17.5 6.5 19 5"/>',
    heart: '<path d="M20 5.8a5 5 0 0 0-8 1.1A5 5 0 0 0 4 5.8c-3.6 3.8.7 7.7 8 13.2 7.3-5.5 11.6-9.4 8-13.2Z"/>',
    truck: '<path d="M3 6h11v11H3V6Zm11 5h4l3 4v2h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
    blocks: '<rect x="3" y="12" width="8" height="8" rx="1"/><rect x="13" y="12" width="8" height="8" rx="1"/><rect x="8" y="2" width="8" height="8" rx="1"/>',
    spark: '<path d="m12 2 2.7 7.3L22 12l-7.3 2.7L12 22l-2.7-7.3L2 12l7.3-2.7L12 2Z"/>',
    notebook: '<rect x="6" y="3" width="14" height="18" rx="2"/><path d="M10 3v18M3 7h5M3 12h5M3 17h5m6-10h3m-3 4h3"/>',
    folder: '<path d="M3 7V4h7l3 3h8v13H3V7Zm0 3h18"/>',
    pencil: '<path d="m4 16-1 5 5-1L20 8l-4-4L4 16Zm9-9 4 4M4 16l4 4"/>',
    paper: '<path d="M7 3h10l4 4v12H7V3Zm10 0v5h4M3 7v14h14M11 12h6m-6 4h6"/>',
    ruler: '<path d="M3 16 16 3l5 5L8 21l-5-5ZM13 6l3 3m-6 0 2 2m-5 1 3 3m-6 0 2 2"/>',
    bag: '<rect x="5" y="7" width="14" height="15" rx="4"/><path d="M9 7V5a3 3 0 0 1 6 0v2M5 13h14"/><rect x="9" y="16" width="6" height="3" rx="1"/>',
    zoom: '<circle cx="10" cy="10" r="6"/><path d="m15 15 5 5M10 7v6m-3-3h6"/>',
    image: '<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8" cy="8" r="1.5"/><path d="m3 17 6-6 4 4 3-3 5 5"/>',
    cart: '<path d="M2 3h3l3 12h11l3-9H6"/><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/>',
    instagram: '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".7" fill="currentColor" stroke="none"/>',
    whatsapp: '<path d="M20.5 11.6a8.5 8.5 0 0 1-12.6 7.5L3 20.5l1.4-4.7a8.5 8.5 0 1 1 16.1-4.2Z"/><path d="M8.3 7.7c-.6.5-.8 1.3-.4 2.3a10 10 0 0 0 5.9 5.4c1 .3 1.8 0 2.2-.7l.5-1-2.4-1.2-.8 1a7 7 0 0 1-3.1-2.9l.8-.9-1.1-2.5-1.6.5Z" fill="currentColor" stroke="none"/>'
  };
  function icono(nombre) {
    return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${dibujos[nombre] || dibujos.image}</svg>`;
  }
  function elemento(etiqueta, clase, texto) {
    const nodo = document.createElement(etiqueta);
    if (clase) nodo.className = clase;
    if (texto !== undefined) nodo.textContent = texto;
    return nodo;
  }
  function mostrarPendiente(contenedor) {
    contenedor.replaceChildren();
    contenedor.className = "product-photo placeholder-photo";
    contenedor.removeAttribute("style");
    contenedor.innerHTML = icono("image");
    contenedor.append(elemento("span", "", "Imagen pendiente"));
  }
  function crearFoto(producto, categoria) {
    const contenedor = elemento("div", "product-photo");
    if (producto.imagen) {
      const imagen = elemento("img", "product-actual-image photo-real");
      imagen.src = producto.imagen;
      imagen.alt = producto.nombre;
      imagen.loading = "lazy";
      imagen.addEventListener("error", () => mostrarPendiente(contenedor), { once: true });
      contenedor.append(imagen);
    } else {
      contenedor.classList.add("sprite", categoria.sector === "toys" ? "sprite-toys" : "sprite-school");
      contenedor.style.setProperty("--col", categoria.foto % 3);
      contenedor.style.setProperty("--row", Math.floor(categoria.foto / 3));
      contenedor.setAttribute("role", "img");
      contenedor.setAttribute("aria-label", `Imagen ilustrativa de ${categoria.nombre.toLowerCase()}`);
    }
    return contenedor;
  }
  // Stock del producto: si quedan menos de 5, se avisa en otro color
  const POCO_STOCK = 5;
  function crearStock(producto, etiqueta) {
    const pocos = producto.stock > 0 && producto.stock < POCO_STOCK;
    let texto = `Stock: ${producto.stock}`;
    if (producto.stock === 0) texto = "Sin stock";
    else if (pocos) texto = producto.stock === 1 ? "¡Queda solo 1 unidad!" : `¡Quedan solo ${producto.stock} unidades!`;
    return elemento(etiqueta, pocos ? "product-stock poco-stock" : "product-stock", texto);
  }
  function crearTarjeta(producto, categoria) {
    productos.set(producto.id, { producto, categoria });
    const articulo = elemento("article", "product-article product-card");
    const boton = elemento("button", "product-open");
    boton.type = "button";
    boton.dataset.producto = producto.id;
    boton.setAttribute("aria-label", `Ampliar imagen de ${producto.nombre}, ${formatoPrecio.format(producto.precio)}`);
    const imagen = elemento("div", "product-image");
    imagen.append(crearFoto(producto, categoria));
    const zoom = elemento("span", "zoom-indicator");
    zoom.innerHTML = icono("zoom");
    imagen.append(zoom);
    const detalle = elemento("div", "product-details");
    detalle.append(elemento("span", "product-name", producto.nombre), elemento("span", "product-description", producto.detalle));
    const filaPrecio = elemento("span", "price-row");
    filaPrecio.append(elemento("span", "product-price", formatoPrecio.format(producto.precio)));
    if (datos.modoMuestra) filaPrecio.append(elemento("span", "price-caption", "Precio de muestra"));
    detalle.append(filaPrecio);
    detalle.append(crearStock(producto, "span"));
    boton.append(imagen, detalle);
    articulo.append(boton);
    const acciones = elemento("div", "product-actions");
    const agregar = elemento("button", "button add-to-cart", producto.stock > 0 ? "Agregar al carrito" : "Sin stock");
    agregar.disabled = producto.stock === 0;
    agregar.type = "button";
    agregar.dataset.agregar = producto.id;
    agregar.setAttribute("aria-label", `Agregar ${producto.nombre} al carrito`);
    acciones.append(agregar);
    articulo.append(acciones);
    return articulo;
  }
  function renderizarSector(sector, navegacionId, contenidoId) {
    const navegacion = document.getElementById(navegacionId);
    const contenido = document.getElementById(contenidoId);
    datos.categorias.filter(categoria => categoria.sector === sector).forEach((categoria, indice) => {
      const enlace = elemento("a", "category-link");
      enlace.href = `#${categoria.id}`;
      enlace.innerHTML = icono(categoria.icono);
      enlace.append(elemento("span", "", categoria.nombre));
      navegacion.append(enlace);
      const seccion = elemento("section", "product-category");
      seccion.id = categoria.id;
      seccion.setAttribute("aria-labelledby", `${categoria.id}-titulo`);
      const cabecera = elemento("div", "category-section-title");
      const textos = elemento("div");
      const titulo = elemento("h3", "", categoria.nombre);
      titulo.id = `${categoria.id}-titulo`;
      textos.append(titulo, elemento("p", "", categoria.descripcion));
      const contador = elemento("span", "section-counter", String(indice + 1).padStart(2, "0"));
      contador.setAttribute("aria-hidden", "true");
      cabecera.append(textos, contador);
      const grilla = elemento("div", "products-grid");
      categoria.productos.forEach(producto => grilla.append(crearTarjeta(producto, categoria)));
      seccion.append(cabecera, grilla);
      contenido.append(seccion);
    });
  }
  renderizarSector("toys", "toy-categories", "toy-products");
  renderizarSector("school", "school-categories", "school-products");
  if ("ResizeObserver" in window) {
    new ResizeObserver(([entrada]) => {
      document.documentElement.style.setProperty("--header-height", `${Math.ceil(entrada.target.getBoundingClientRect().height)}px`);
    }).observe(document.querySelector(".site-header"));
  }
  document.getElementById("current-year").textContent = new Date().getFullYear();
  document.querySelectorAll("[data-store-name]").forEach(nodo => {
    nodo.replaceChildren(document.createTextNode(datos.nombre), elemento("span", "brand-dot", "."));
  });
  document.querySelectorAll("[data-store-title]").forEach(nodo => { nodo.textContent = datos.nombre; });
  document.title = `${datos.nombre} · Juguetería & Librería`;
  document.querySelector(".brand").setAttribute("aria-label", `${datos.nombre}, inicio`);
  if (!datos.modoMuestra) {
    document.querySelector(".sample-banner").hidden = true;
    document.querySelector(".sample-footer").hidden = true;
    document.querySelector(".dialog-note").hidden = true;
    document.querySelector(".price-label").textContent = "PRECIO";
    document.getElementById("cart-sample-note").hidden = true;
  }
  function cerrarDialogo() { dialog.close(); }
  document.addEventListener("click", evento => {
    const boton = evento.target.closest("[data-producto]");
    if (!boton) return;
    const { producto, categoria } = productos.get(boton.dataset.producto);
    ultimoBoton = boton;
    document.getElementById("dialog-image").replaceChildren(crearFoto(producto, categoria));
    document.getElementById("dialog-title").textContent = producto.nombre;
    document.getElementById("dialog-category").textContent = categoria.nombre;
    document.getElementById("dialog-description").textContent = producto.detalle;
    document.getElementById("dialog-price").textContent = formatoPrecio.format(producto.precio);
    document.getElementById("dialog-stock").replaceWith(Object.assign(crearStock(producto, "p"), { id: "dialog-stock" }));
    document.getElementById("dialog-add").dataset.agregar = producto.id;
    document.getElementById("dialog-add").disabled = producto.stock === 0;
    document.getElementById("dialog-feedback").textContent = "";
    dialog.showModal();
    document.body.classList.add("dialog-open");
  });
  document.querySelector(".dialog-close").addEventListener("click", cerrarDialogo);
  document.querySelector(".dialog-back").addEventListener("click", cerrarDialogo);
  dialog.addEventListener("click", evento => {
    if (evento.target !== dialog) return;
    const rect = dialog.getBoundingClientRect();
    if (evento.clientX < rect.left || evento.clientX > rect.right || evento.clientY < rect.top || evento.clientY > rect.bottom) cerrarDialogo();
  });
  dialog.addEventListener("close", () => {
    actualizarBloqueo();
    if (ultimoBoton) ultimoBoton.focus({ preventScroll: true });
  });
  function actualizarBloqueo() {
    document.body.classList.toggle("dialog-open", Boolean(document.querySelector("dialog[open]")));
  }
  const formatearCentavos = cantidad => formatoPrecio.format(cantidad / 100);
  function mensajePedido() {
    const encabezado = datos.modoMuestra ? `Hola, ${datos.nombre}. Estoy probando el catálogo de muestra:` : `Hola, ${datos.nombre}. Quisiera consultar este pedido:`;
    return [encabezado, "", ...carrito.lineas().map(l => `${l.cantidad} × ${l.producto.nombre} — ${formatearCentavos(l.subtotalCentavos)}`), "", `Total de productos: ${formatearCentavos(carrito.resumen().totalCentavos)}`, "", datos.modoMuestra ? "Los productos y precios son ilustrativos." : "¿Me confirman disponibilidad y cómo coordinar el pedido?"].join("\n");
  }
  function guardarCarrito() {
    try { localStorage.setItem(claveCarrito, JSON.stringify(carrito.serializar())); } catch { }
  }
  function anunciar(texto) {
    const aviso = document.getElementById("cart-announcement");
    aviso.textContent = texto;
    if (dialog.open) document.getElementById("dialog-feedback").textContent = texto;
    aviso.classList.add("visible");
    clearTimeout(temporizadorAviso);
    temporizadorAviso = setTimeout(() => { aviso.classList.remove("visible"); aviso.textContent = ""; }, 3000);
  }
  function renderizarCarrito() {
    const resumen = carrito.resumen();
    document.getElementById("cart-count").textContent = resumen.cantidad;
    document.getElementById("open-cart").setAttribute("aria-label", `Abrir carrito, ${resumen.cantidad} ${resumen.cantidad === 1 ? "producto" : "productos"}`);
    document.getElementById("cart-total").textContent = formatearCentavos(resumen.totalCentavos);
    document.getElementById("cart-empty").hidden = resumen.cantidad > 0;
    document.getElementById("cart-content").hidden = resumen.cantidad === 0;
    const lista = document.getElementById("cart-items");
    lista.replaceChildren();
    carrito.lineas().forEach(({ producto, cantidad, subtotalCentavos }) => {
      const categoria = productos.get(producto.id).categoria;
      const fila = elemento("li", "cart-item");
      const miniatura = elemento("div", "cart-thumbnail");
      miniatura.append(crearFoto(producto, categoria));
      const detalle = elemento("div", "cart-item-info");
      detalle.append(elemento("h3", "", producto.nombre), elemento("p", "cart-unit-price", `${formatoPrecio.format(producto.precio)} por unidad`));
      const controles = elemento("div", "quantity-controls");
      const menos = elemento("button", "quantity-button", "−");
      menos.type = "button"; menos.dataset.cambiar = producto.id; menos.dataset.paso = "-1";
      menos.setAttribute("aria-label", `Quitar una unidad de ${producto.nombre}`);
      const entrada = elemento("input", "quantity-input");
      entrada.type = "number"; entrada.min = "1"; entrada.max = String(carrito.maximo(producto.id)); entrada.step = "1";
      entrada.value = cantidad; entrada.inputMode = "numeric"; entrada.dataset.cantidad = producto.id;
      entrada.setAttribute("aria-label", `Cantidad de ${producto.nombre}`);
      const mas = elemento("button", "quantity-button", "+");
      mas.type = "button"; mas.dataset.cambiar = producto.id; mas.dataset.paso = "1";
      mas.disabled = cantidad >= carrito.maximo(producto.id);
      mas.setAttribute("aria-label", `Agregar una unidad de ${producto.nombre}`);
      controles.append(menos, entrada, mas);
      detalle.append(controles);
      const lateral = elemento("div", "cart-item-side");
      const quitar = elemento("button", "remove-item", "Quitar");
      quitar.type = "button"; quitar.dataset.quitar = producto.id;
      quitar.setAttribute("aria-label", `Quitar ${producto.nombre} del carrito`);
      lateral.append(elemento("strong", "", formatearCentavos(subtotalCentavos)), quitar);
      fila.append(miniatura, detalle, lateral);
      lista.append(fila);
    });
    const enlace = window.CarritoAlomer.whatsapp(datos.whatsapp, mensajePedido());
    const pedido = document.getElementById("cart-order");
    pedido.hidden = !enlace;
    if (enlace) pedido.href = enlace;
    else pedido.removeAttribute("href");
    document.getElementById("cart-contact-note").hidden = Boolean(enlace);
  }
  function aplicarCambio() { guardarCarrito(); renderizarCarrito(); }
  function recuperarFoco(id, selector) {
    const fila = [...document.querySelectorAll("#cart-items li")].find(li => li.querySelector("[data-cantidad]").dataset.cantidad === id);
    if (fila) fila.querySelector(selector).focus();
    else document.getElementById("close-cart").focus();
  }
  document.addEventListener("click", evento => {
    const agregar = evento.target.closest("[data-agregar]");
    if (agregar) {
      if (carrito.agregar(agregar.dataset.agregar)) {
        aplicarCambio();
        anunciar(`${productos.get(agregar.dataset.agregar).producto.nombre} agregado al carrito`);
      } else anunciar(`No hay más stock: podés elegir hasta ${carrito.maximo(agregar.dataset.agregar)} unidades.`);
      return;
    }
    const cambiar = evento.target.closest("[data-cambiar]");
    if (cambiar) {
      const id = cambiar.dataset.cambiar;
      carrito.fijar(id, carrito.cantidad(id) + Number(cambiar.dataset.paso)); aplicarCambio();
      recuperarFoco(id, cambiar.dataset.paso === "1" && carrito.cantidad(id) < carrito.maximo(id) ? '[data-paso="1"]' : '[data-paso="-1"]');
      return;
    }
    const quitar = evento.target.closest("[data-quitar]");
    if (quitar) {
      const nombre = productos.get(quitar.dataset.quitar).producto.nombre;
      carrito.quitar(quitar.dataset.quitar); aplicarCambio(); document.getElementById("close-cart").focus();
      anunciar(`${nombre} quitado del carrito`);
    }
  });
  document.addEventListener("change", evento => {
    const entrada = evento.target.closest("[data-cantidad]");
    if (!entrada) return;
    const id = entrada.dataset.cantidad;
    const n = Number(entrada.value);
    if (!entrada.value.trim() || n < 1 || !carrito.fijar(id, n)) {
      entrada.value = carrito.cantidad(id);
      anunciar(`Ingresá una cantidad entera entre 1 y ${carrito.maximo(id)}.`);
    } else { aplicarCambio(); recuperarFoco(id, "[data-cantidad]"); }
  });
  document.getElementById("open-cart").addEventListener("click", () => {
    renderizarCarrito(); dialogCarrito.showModal(); actualizarBloqueo();
  });
  // Confirmar compra: manda el carrito a la API y muestra su respuesta, sin salir de la página.
  // La venta queda a nombre de la cuenta que ingresó (sin cuenta, el formulario no aparece).
  document.getElementById("form-compra")?.addEventListener("submit", async evento => {
    evento.preventDefault();
    const formulario = evento.target;
    const boton = formulario.querySelector("button");
    const aviso = document.getElementById("compra-dialog");
    const mensaje = document.getElementById("compra-mensaje");
    boton.disabled = true;   // evita que un doble clic guarde la compra dos veces
    try {
      const resultado = await api("comprar.php", "POST", { carrito: carrito.serializar() });
      mensaje.textContent = resultado.mensaje;
      carrito = window.CarritoAlomer.crear(listaProductos);   // vacía el carrito
      aplicarCambio();
      aviso.addEventListener("close", () => location.reload());   // al aceptar, recarga con el stock nuevo
    } catch (error) {
      mensaje.textContent = error.message;
      // 409 = sin stock o producto de baja: al aceptar, recarga para mostrar el stock actualizado
      if (error.codigo === 409) aviso.addEventListener("close", () => location.reload(), { once: true });
    }
    boton.disabled = false;
    aviso.showModal();
  });
  document.getElementById("close-cart").addEventListener("click", () => dialogCarrito.close());
  document.querySelectorAll("[data-close-cart]").forEach(boton => boton.addEventListener("click", () => dialogCarrito.close()));
  [dialogCarrito, dialogContacto].forEach(modal => {
    modal.addEventListener("close", actualizarBloqueo);
    modal.addEventListener("click", evento => {
      if (evento.target !== modal) return;
      const r = modal.getBoundingClientRect();
      if (evento.clientX < r.left || evento.clientX > r.right || evento.clientY < r.top || evento.clientY > r.bottom) modal.close();
    });
  });
  document.getElementById("close-contact").addEventListener("click", () => dialogContacto.close());
  document.querySelectorAll("[data-cart-icon]").forEach(nodo => { nodo.innerHTML = icono("cart"); });
  document.querySelectorAll("[data-whatsapp-icon]").forEach(nodo => { nodo.innerHTML = icono("whatsapp"); });
  document.querySelectorAll("[data-contacto]").forEach(boton => {
    const tipo = boton.dataset.contacto;
    if (!boton.querySelector("svg")) boton.innerHTML = icono(tipo);
    const enlace = tipo === "whatsapp" ? window.CarritoAlomer.whatsapp(datos.whatsapp, `Hola, ${datos.nombre}. Quisiera hacer una consulta.`) : window.CarritoAlomer.instagram(datos.instagram);
    if (enlace) {
      const link = elemento("a", boton.className);
      link.innerHTML = boton.innerHTML; link.href = enlace; link.target = "_blank"; link.rel = "noopener noreferrer";
      link.setAttribute("aria-label", boton.getAttribute("aria-label"));
      boton.replaceWith(link);
    } else {
      boton.title = `${tipo === "whatsapp" ? "WhatsApp" : "Instagram"}: contacto próximamente`;
      boton.addEventListener("click", () => {
        document.getElementById("contact-message").textContent = tipo === "whatsapp" ? "El número de WhatsApp del negocio estará disponible próximamente." : "El perfil de Instagram del negocio estará disponible próximamente.";
        dialogContacto.showModal(); actualizarBloqueo();
      });
    }
  });
  window.addEventListener("storage", evento => {
    if (evento.key !== claveCarrito && evento.key !== null) return;
    carrito = window.CarritoAlomer.crear(listaProductos, leerCarrito(evento.key === null ? null : evento.newValue));
    renderizarCarrito();
  });
  renderizarCarrito();
  const enlacesCategoria = [...document.querySelectorAll(".category-link")];
  function actualizarCategoria() {
    enlacesCategoria.forEach(enlace => {
      if (enlace.hash === window.location.hash) enlace.setAttribute("aria-current", "location");
      else enlace.removeAttribute("aria-current");
    });
  }
  window.addEventListener("hashchange", actualizarCategoria);
  actualizarCategoria();
  if (window.location.hash) {
    const destino = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
    if (destino) requestAnimationFrame(() => destino.scrollIntoView({ behavior: "instant" }));
  }
})();
