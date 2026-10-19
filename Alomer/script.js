(() => {
  "use strict";
  const datos = window.DATOS_CATALOGO;
  const formatoPrecio = new Intl.NumberFormat("es-AR", { style: "currency", currency: "ARS", maximumFractionDigits: 0 });
  const productos = new Map();
  const dialog = document.getElementById("product-dialog");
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
    image: '<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8" cy="8" r="1.5"/><path d="m3 17 6-6 4 4 3-3 5 5"/>'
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
  function crearTarjeta(producto, categoria) {
    productos.set(producto.id, { producto, categoria });
    const articulo = elemento("article", "product-article");
    const boton = elemento("button", "product-card");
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
    boton.append(imagen, detalle);
    articulo.append(boton);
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
    nodo.replaceChildren(document.createTextNode(datos.nombre.toLocaleLowerCase("es-AR")), elemento("span", "brand-dot", "."));
  });
  document.querySelectorAll("[data-store-title]").forEach(nodo => { nodo.textContent = datos.nombre; });
  document.title = `${datos.nombre} · Juguetería & Librería`;
  document.querySelector(".brand").setAttribute("aria-label", `${datos.nombre}, inicio`);
  if (!datos.modoMuestra) {
    document.querySelector(".sample-banner").hidden = true;
    document.querySelector(".sample-footer").hidden = true;
    document.querySelector(".dialog-note").hidden = true;
    document.querySelector(".price-label").textContent = "PRECIO";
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
    document.body.classList.remove("dialog-open");
    if (ultimoBoton) ultimoBoton.focus({ preventScroll: true });
  });
  const enlacesCategoria = [...document.querySelectorAll(".category-link")];
  function actualizarCategoria() {
    enlacesCategoria.forEach(enlace => {
      if (enlace.hash === window.location.hash) enlace.setAttribute("aria-current", "location");
      else enlace.removeAttribute("aria-current");
    });
  }
  window.addEventListener("hashchange", actualizarCategoria);
  actualizarCategoria();
  // Los productos se insertan después de cargar el HTML: respetar un enlace directo a una categoría.
  if (window.location.hash) {
    const destino = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
    if (destino) requestAnimationFrame(() => destino.scrollIntoView({ behavior: "instant" }));
  }
})();
