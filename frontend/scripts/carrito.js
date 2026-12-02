((global) => {
  "use strict";
  const MAX_CANTIDAD = 99;
  function crear(lista, guardado = []) {
    const catalogo = new Map(lista.filter(p => p && typeof p.id === "string" && Number.isFinite(p.precio) && p.precio >= 0).map(p => [p.id, p]));
    const cantidades = new Map();
    function maximo(id) { return Math.min(MAX_CANTIDAD, catalogo.get(id)?.stock ?? 0); }
    function fijar(id, cantidad) {
      if (!catalogo.has(id) || !Number.isInteger(cantidad) || cantidad < 0 || cantidad > maximo(id)) return false;
      if (cantidad === 0) cantidades.delete(id);
      else cantidades.set(id, cantidad);
      return true;
    }
    if (Array.isArray(guardado)) guardado.slice(0, 1000).forEach(fila => {
      if (fila && Number.isInteger(fila.cantidad) && fila.cantidad > 0 && fila.cantidad <= MAX_CANTIDAD) fijar(fila.id, Math.min(maximo(fila.id), (cantidades.get(fila.id) || 0) + fila.cantidad));
    });
    function lineas() {
      return [...cantidades].map(([id, cantidad]) => {
        const producto = catalogo.get(id);
        const precioCentavos = Math.round(producto.precio * 100);
        return { producto, cantidad, precioCentavos, subtotalCentavos: precioCentavos * cantidad };
      });
    }
    return {
      fijar,
      maximo,
      agregar(id) { const cantidad = cantidades.get(id) || 0; return fijar(id, cantidad + 1); },
      quitar(id) { return cantidades.delete(id); },
      cantidad(id) { return cantidades.get(id) || 0; },
      lineas,
      resumen() { return lineas().reduce((a, l) => ({ cantidad: a.cantidad + l.cantidad, totalCentavos: a.totalCentavos + l.subtotalCentavos }), { cantidad: 0, totalCentavos: 0 }); },
      serializar() { return [...cantidades].map(([id, cantidad]) => ({ id, cantidad })); }
    };
  }
  function whatsapp(numero, mensaje = "") {
    const limpio = String(numero || "").trim().replace(/[+\s().-]/g, "");
    if (!/^[1-9]\d{7,14}$/.test(limpio)) return "";
    return `https://wa.me/${limpio}${mensaje ? `?text=${encodeURIComponent(mensaje)}` : ""}`;
  }
  function instagram(cuenta) {
    let usuario = String(cuenta || "").trim();
    if (/^https?:\/\//i.test(usuario)) {
      try {
        const url = new URL(usuario);
        if (!["instagram.com", "www.instagram.com"].includes(url.hostname.toLowerCase())) return "";
        usuario = url.pathname.replace(/^\/|\/$/g, "");
      } catch { return ""; }
    }
    usuario = usuario.replace(/^@/, "");
    return /^[A-Za-z0-9._]{1,30}$/.test(usuario) ? `https://www.instagram.com/${usuario}/` : "";
  }
  const api = { crear, whatsapp, instagram, MAX_CANTIDAD };
  global.CarritoAlomer = api;
  if (typeof module !== "undefined" && module.exports) module.exports = api;
})(typeof window !== "undefined" ? window : globalThis);
