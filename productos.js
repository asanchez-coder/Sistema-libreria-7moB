window.DATOS_CATALOGO = {
  nombre: "Alomer",
  modoMuestra: true,
  whatsapp: "5492916481849",
  instagram: "alomer.bb",
  categorias: [
    { id: "juegos-de-mesa", sector: "toys", nombre: "Juegos de mesa", descripcion: "Para compartir una partida en familia o con amigos.", icono: "dice", foto: 0 },
    { id: "primera-infancia", sector: "toys", nombre: "Bebés y primera infancia", descripcion: "Primeros juguetes para explorar formas, sonidos y colores.", icono: "sun", foto: 5 },
    { id: "peluches-y-munecos", sector: "toys", nombre: "Peluches y muñecos", descripcion: "Compañeros de juego para imaginar nuevas historias.", icono: "heart", foto: 2 },
    { id: "autos-y-vehiculos", sector: "toys", nombre: "Autos y vehículos", descripcion: "Pequeños vehículos para grandes aventuras.", icono: "truck", foto: 3 },
    { id: "construccion", sector: "toys", nombre: "Construcción", descripcion: "Armar, desarmar y volver a imaginar.", icono: "blocks", foto: 4 },
    { id: "ninos-y-juegos-creativos", sector: "toys", nombre: "Niños y juegos creativos", descripcion: "Propuestas para aprender jugando y dejar volar la imaginación.", icono: "spark", foto: 1 },
    { id: "cuadernillos-y-cuadernos", sector: "school", nombre: "Cuadernillos y cuadernos", descripcion: "Para las primeras letras, apuntes y nuevas ideas.", icono: "notebook", foto: 0 },
    { id: "carpetas-y-archivadores", sector: "school", nombre: "Carpetas y archivadores", descripcion: "Todo en orden, en la escuela y en casa.", icono: "folder", foto: 1 },
    { id: "lapices-y-lapiceras", sector: "school", nombre: "Lápices y lapiceras", descripcion: "Lo esencial para escribir, dibujar y darle color a una idea.", icono: "pencil", foto: 2 },
    { id: "papeles-y-cartulinas", sector: "school", nombre: "Papeles y cartulinas", descripcion: "Una base para cada proyecto escolar o creativo.", icono: "paper", foto: 3 },
    { id: "utiles-y-geometria", sector: "school", nombre: "Útiles y geometría", descripcion: "Los pequeños indispensables de la cartuchera.", icono: "ruler", foto: 4 },
    { id: "cartucheras-y-mochilas", sector: "school", nombre: "Cartucheras y mochilas", descripcion: "Para llevar todo lo necesario cada día.", icono: "bag", foto: 5 }
  ]
};

// Llama a la API, recibe los productos en JSON y los ubica en su categoría
async function cargarProductos() {
  let filas = [];
  try {
    const respuesta = await fetch("api.php");
    filas = await respuesta.json();
  } catch {
    alert("No se pudieron cargar los productos. Fijate que Apache y MySQL estén prendidos en XAMPP.");
  }
  window.DATOS_CATALOGO.categorias.forEach(categoria => {
    categoria.productos = filas
      .filter(fila => fila.categoria === categoria.nombre)
      .map(fila => ({
        id: String(fila.id_producto),
        nombre: fila.nombre,
        detalle: fila.descripcion,
        precio: Number(fila.precio),
        imagen: fila.imagen,
        stock: Number(fila.stock)
      }));
  });
}
