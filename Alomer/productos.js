/* EDITÁ AQUÍ el nombre, los precios y las imágenes del negocio.
   Para usar una foto real: imagen: "assets/mis-fotos/cuaderno.jpg".
   Si dejás imagen vacía, se usa la foto ilustrativa de esa categoría.
   Los precios son números en pesos argentinos, sin puntos ni signos. */
window.DATOS_CATALOGO = {
  nombre: "La Abuela",
  modoMuestra: true,
  categorias: [
    { id: "juegos-de-mesa", sector: "toys", nombre: "Juegos de mesa", descripcion: "Para compartir una partida en familia o con amigos.", icono: "dice", foto: 0,
      productos: [
        { id: "mesa-1", nombre: "Juego de recorrido", detalle: "Tablero, dados y fichas de colores", precio: 12500, imagen: "" },
        { id: "mesa-2", nombre: "Dominó clásico", detalle: "Un clásico para toda la familia", precio: 6800, imagen: "" },
        { id: "mesa-3", nombre: "Juego de memoria", detalle: "Pares de imágenes para encontrar", precio: 8500, imagen: "" }
      ] },
    { id: "primera-infancia", sector: "toys", nombre: "Bebés y primera infancia", descripcion: "Primeros juguetes para explorar formas, sonidos y colores.", icono: "sun", foto: 5,
      productos: [
        { id: "bebe-1", nombre: "Sonajero de colores", detalle: "Diseño liviano y fácil de agarrar", precio: 4800, imagen: "" },
        { id: "bebe-2", nombre: "Set de sonajeros", detalle: "Diferentes formas y sonidos", precio: 7900, imagen: "" },
        { id: "bebe-3", nombre: "Juguete de encastre", detalle: "Para descubrir formas y colores", precio: 9800, imagen: "" }
      ] },
    { id: "peluches-y-munecos", sector: "toys", nombre: "Peluches y muñecos", descripcion: "Compañeros de juego para imaginar nuevas historias.", icono: "heart", foto: 2,
      productos: [
        { id: "peluche-1", nombre: "Osito de peluche", detalle: "Un compañero suave y clásico", precio: 14500, imagen: "" },
        { id: "peluche-2", nombre: "Peluche mediano", detalle: "Distintos personajes y colores", precio: 18900, imagen: "" },
        { id: "peluche-3", nombre: "Muñeco de tela", detalle: "Para acompañar cada aventura", precio: 11200, imagen: "" }
      ] },
    { id: "autos-y-vehiculos", sector: "toys", nombre: "Autos y vehículos", descripcion: "Pequeños vehículos para grandes aventuras.", icono: "truck", foto: 3,
      productos: [
        { id: "auto-1", nombre: "Auto de juguete", detalle: "Modelo compacto de colores", precio: 3900, imagen: "" },
        { id: "auto-2", nombre: "Set de vehículos", detalle: "Varios modelos para coleccionar", precio: 10500, imagen: "" },
        { id: "auto-3", nombre: "Camión de juguete", detalle: "Para inventar recorridos e historias", precio: 8900, imagen: "" }
      ] },
    { id: "construccion", sector: "toys", nombre: "Construcción", descripcion: "Armar, desarmar y volver a imaginar.", icono: "blocks", foto: 4,
      productos: [
        { id: "bloque-1", nombre: "Set de bloques", detalle: "Piezas de colores para construir", precio: 15900, imagen: "" },
        { id: "bloque-2", nombre: "Bloques de encastre", detalle: "Un set para crear distintas formas", precio: 12400, imagen: "" },
        { id: "bloque-3", nombre: "Caja de construcción", detalle: "Más piezas, más posibilidades", precio: 22800, imagen: "" }
      ] },
    { id: "ninos-y-juegos-creativos", sector: "toys", nombre: "Niños y juegos creativos", descripcion: "Propuestas para aprender jugando y dejar volar la imaginación.", icono: "spark", foto: 1,
      productos: [
        { id: "creativo-1", nombre: "Bloques de madera", detalle: "Formas y colores para combinar", precio: 11800, imagen: "" },
        { id: "creativo-2", nombre: "Juego de equilibrio", detalle: "Para probar distintas construcciones", precio: 9600, imagen: "" },
        { id: "creativo-3", nombre: "Set de formas", detalle: "Una propuesta para crear y aprender", precio: 13500, imagen: "" }
      ] },
    { id: "cuadernillos-y-cuadernos", sector: "school", nombre: "Cuadernillos y cuadernos", descripcion: "Para las primeras letras, apuntes y nuevas ideas.", icono: "notebook", foto: 0,
      productos: [
        { id: "cuaderno-1", nombre: "Cuadernillo A4", detalle: "Rayado · 48 hojas", precio: 3200, imagen: "" },
        { id: "cuaderno-2", nombre: "Cuaderno espiral", detalle: "Rayado · 80 hojas", precio: 5900, imagen: "" },
        { id: "cuaderno-3", nombre: "Cuaderno cuadriculado", detalle: "Espiral · 80 hojas", precio: 5900, imagen: "" }
      ] },
    { id: "carpetas-y-archivadores", sector: "school", nombre: "Carpetas y archivadores", descripcion: "Todo en orden, en la escuela y en casa.", icono: "folder", foto: 1,
      productos: [
        { id: "carpeta-1", nombre: "Carpeta de anillos", detalle: "Tamaño escolar · tapa rígida", precio: 6500, imagen: "" },
        { id: "carpeta-2", nombre: "Carpeta A4", detalle: "Con elástico · distintos colores", precio: 3800, imagen: "" },
        { id: "carpeta-3", nombre: "Archivador", detalle: "Para organizar documentos y apuntes", precio: 7900, imagen: "" }
      ] },
    { id: "lapices-y-lapiceras", sector: "school", nombre: "Lápices y lapiceras", descripcion: "Lo esencial para escribir, dibujar y darle color a una idea.", icono: "pencil", foto: 2,
      productos: [
        { id: "lapiz-1", nombre: "Lápices de colores", detalle: "Caja de 12 colores", precio: 4200, imagen: "" },
        { id: "lapiz-2", nombre: "Set de lapiceras", detalle: "Azul, negra y roja", precio: 2100, imagen: "" },
        { id: "lapiz-3", nombre: "Lápices de grafito", detalle: "Set de 3 unidades", precio: 1800, imagen: "" }
      ] },
    { id: "papeles-y-cartulinas", sector: "school", nombre: "Papeles y cartulinas", descripcion: "Una base para cada proyecto escolar o creativo.", icono: "paper", foto: 3,
      productos: [
        { id: "papel-1", nombre: "Cartulinas de colores", detalle: "Pack surtido", precio: 2400, imagen: "" },
        { id: "papel-2", nombre: "Papeles para manualidades", detalle: "Distintos colores y terminaciones", precio: 3500, imagen: "" },
        { id: "papel-3", nombre: "Hojas para carpeta", detalle: "Rayadas · pack de 96 hojas", precio: 4100, imagen: "" }
      ] },
    { id: "utiles-y-geometria", sector: "school", nombre: "Útiles y geometría", descripcion: "Los pequeños indispensables de la cartuchera.", icono: "ruler", foto: 4,
      productos: [
        { id: "util-1", nombre: "Set de geometría", detalle: "Regla, escuadras y transportador", precio: 2900, imagen: "" },
        { id: "util-2", nombre: "Tijera escolar", detalle: "Mango de colores", precio: 1900, imagen: "" },
        { id: "util-3", nombre: "Adhesivo en barra", detalle: "Para papeles y trabajos escolares", precio: 1500, imagen: "" }
      ] },
    { id: "cartucheras-y-mochilas", sector: "school", nombre: "Cartucheras y mochilas", descripcion: "Para llevar todo lo necesario cada día.", icono: "bag", foto: 5,
      productos: [
        { id: "bolso-1", nombre: "Cartuchera simple", detalle: "Con cierre · distintos colores", precio: 4800, imagen: "" },
        { id: "bolso-2", nombre: "Cartuchera doble", detalle: "Dos compartimentos", precio: 6900, imagen: "" },
        { id: "bolso-3", nombre: "Mochila escolar", detalle: "Bolsillo frontal y tiras regulables", precio: 24500, imagen: "" }
      ] }
  ]
};
