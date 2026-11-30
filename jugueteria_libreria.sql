DROP DATABASE IF EXISTS jugueteria_libreria;

CREATE DATABASE jugueteria_libreria;

USE jugueteria_libreria;

SHOW DATABASES;

CREATE TABLE CLIENTE (
    id_cliente   INT AUTO_INCREMENT,
    nombre       VARCHAR(50) NOT NULL,
    apellido     VARCHAR(50) NOT NULL,
    PRIMARY KEY (id_cliente)
);

CREATE TABLE EMPLEADO (
    id_empleado  INT AUTO_INCREMENT,
    nombre       VARCHAR(50) NOT NULL,
    apellido     VARCHAR(50) NOT NULL,
    puesto       VARCHAR(50),
    PRIMARY KEY (id_empleado)
);

CREATE TABLE VENTA (
    id_venta     INT AUTO_INCREMENT,
    fecha        DATE NOT NULL,
    total        DECIMAL(10,2) NOT NULL,
    id_empleado  INT NOT NULL,
    id_cliente   INT NOT NULL,
    PRIMARY KEY (id_venta),
    FOREIGN KEY (id_empleado) REFERENCES EMPLEADO(id_empleado),
    FOREIGN KEY (id_cliente)  REFERENCES CLIENTE(id_cliente)
);

CREATE TABLE PRODUCTO (
    id_producto  INT AUTO_INCREMENT,
    nombre       VARCHAR(100) NOT NULL,
    descripcion  VARCHAR(255),
    precio       DECIMAL(10,2) NOT NULL,
    categoria    VARCHAR(50) NOT NULL,
    stock        INT NOT NULL DEFAULT 0,
    stock_minimo INT NOT NULL DEFAULT 0,
    imagen       VARCHAR(100),
    PRIMARY KEY (id_producto)
);

CREATE TABLE DETALLE_VENTA (
    id_detalle_venta INT AUTO_INCREMENT,
    cantidad         INT NOT NULL,
    precio           DECIMAL(10,2) NOT NULL,
    id_venta         INT NOT NULL,
    id_producto      INT NOT NULL,
    PRIMARY KEY (id_detalle_venta),
    FOREIGN KEY (id_venta)    REFERENCES VENTA(id_venta),
    FOREIGN KEY (id_producto) REFERENCES PRODUCTO(id_producto)
);

CREATE TABLE PROVEEDOR (
    id_proveedor INT AUTO_INCREMENT,
    nombre       VARCHAR(100) NOT NULL,
    telefono     VARCHAR(20),
    email        VARCHAR(100),
    PRIMARY KEY (id_proveedor)
);

CREATE TABLE PROVEEDOR_PRODUCTO (
    id_proveedor INT NOT NULL,
    id_producto  INT NOT NULL,
    precio_costo DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id_proveedor, id_producto),
    FOREIGN KEY (id_proveedor) REFERENCES PROVEEDOR(id_proveedor),
    FOREIGN KEY (id_producto)  REFERENCES PRODUCTO(id_producto)
);

CREATE TABLE PEDIDO_COMPRA (
    id_compra    INT AUTO_INCREMENT,
    fecha        DATE NOT NULL,
    id_proveedor INT NOT NULL,
    PRIMARY KEY (id_compra),
    FOREIGN KEY (id_proveedor) REFERENCES PROVEEDOR(id_proveedor)
);

CREATE TABLE DETALLE_COMPRA (
    id_detalle_compra INT AUTO_INCREMENT,
    cantidad          INT NOT NULL,
    precio_costo      DECIMAL(10,2) NOT NULL,
    id_compra         INT NOT NULL,
    id_producto       INT NOT NULL,
    PRIMARY KEY (id_detalle_compra),
    FOREIGN KEY (id_compra)   REFERENCES PEDIDO_COMPRA(id_compra),
    FOREIGN KEY (id_producto) REFERENCES PRODUCTO(id_producto)
);

INSERT INTO CLIENTE (nombre, apellido) VALUES
('Martina', 'Gómez'),
('Lucas', 'Fernández'),
('Sofía', 'Romano'),
('Mateo', 'López'),
('Valentina', 'Martínez'),
('Benjamín', 'Acosta'),
('Camila', 'Herrera'),
('Tomás', 'Díaz');

INSERT INTO EMPLEADO (nombre, apellido, puesto) VALUES
('Jorge', 'Medina', 'Dueño'),
('Laura', 'Benítez', 'Vendedora'),
('Diego', 'Suárez', 'Encargado de depósito'),
('Paula', 'Romero', 'Ventas online');

INSERT INTO PRODUCTO (nombre, descripcion, precio, categoria, stock, stock_minimo, imagen) VALUES
('Domino Premium', '28 fichas · estilo madera', 22800, 'Juegos de mesa', 8, 3, 'img/Domino 2.png'),
('Juego de la Oca', 'Un clásico para toda la familia', 26800, 'Juegos de mesa', 10, 3, 'img/Juego de la Oca.png'),
('Domino clasicos', '28 piezas con personajes de cuentos', 23900, 'Juegos de mesa', 6, 3, 'img/Domino.png'),
('Peluche sonajero', 'Vaquita de tela con aros y mordillo', 11800, 'Bebés y primera infancia', 12, 4, 'img/infancia peluche.png'),
('Set de sonajeros', 'Con botones, espejo, música y sonidos', 18000, 'Bebés y primera infancia', 7, 3, 'img/infancia celular sapo.png'),
('Juguete de encastre', 'De tela, con texturas, colitas y mordillo', 13000, 'Bebés y primera infancia', 2, 3, 'img/Primera infancia libro.png'),
('Vaquita de peluche', 'Redondo, suave y lindo para abrazar', 33000, 'Peluches y muñecos', 5, 2, 'img/Peluche vaquita.png'),
('Peluche Dona', 'Dona rosa con carita y confites', 15000, 'Peluches y muñecos', 14, 4, 'img/Peluche dona.png'),
('Peluche squishy', 'Amarillo, redondo y súper suave', 23000, 'Peluches y muñecos', 9, 3, 'img/Peluche amarrillo.png'),
('Autos metalicos', 'Set de 5 autos de metal · escala 1:64', 4400, 'Autos y vehículos', 30, 10, 'img/Conjunto autos.png'),
('Set de autos Cars', '4 autos coleccionables · acción pull back', 29000, 'Autos y vehículos', 4, 2, 'img/Autos Cars.png'),
('Camión de juguete', 'Volcador con caja que se levanta', 5300, 'Autos y vehículos', 18, 5, 'img/auto.png'),
('Bloques Frozen', 'Balde con bloques para encastrar', 21800, 'Construcción', 6, 2, 'img/frozen_bloques_fondo_blanco.png'),
('Blo koco', '24 bloques grandes · incluye ruedas', 14700, 'Construcción', 11, 3, 'img/Construccion bloques.png'),
('1,2 y 3 hasta arriba', '8 vasos apilables con números', 23800, 'Construcción', 0, 2, 'img/Construccion ordenar numeros.png'),
('Geometrik forms', '36 piezas para encastrar y armar figuras', 41300, 'Niños y juegos creativos', 3, 2, 'img/Construccion 2.png'),
('Magnetik shapes', '25 piezas magnéticas para construir', 36000, 'Niños y juegos creativos', 5, 2, 'img/Construccion.png'),
('Set de pulseras Tiny', 'Mostacillas, letras e hilo para armar pulseras', 21000, 'Niños y juegos creativos', 15, 4, 'img/Kit de pulseras.png'),
('Cuaderno America', 'Tapa dura · 42 hojas rayadas · 16 x 21 cm', 4500, 'Cuadernillos y cuadernos', 60, 20, 'img/Cuaderno amarillo AMÉRICA.png'),
('Cuaderno Épica', 'Tapa dura · 48 hojas rayadas · 19 x 24 cm', 8800, 'Cuadernillos y cuadernos', 35, 15, 'img/Cuaderno rojo Epica.png'),
('Cuadernillo A4', 'Espiral · 80 hojas', 4200, 'Cuadernillos y cuadernos', 40, 15, 'img/Cuadernillo A4.png'),
('Carpeta Hello Kitty', 'Tamaño escolar · tapa rígida', 16000, 'Carpetas y archivadores', 12, 4, 'img/Carpeta Hello  Kitty.png'),
('Carpeta Kuromi', 'Tapa rígida negra con detalles holográficos', 15500, 'Carpetas y archivadores', 10, 4, 'img/Carpeta kuromi.png'),
('Carpeta Messi', 'Tapa rígida · diseño Argentina 10', 8900, 'Carpetas y archivadores', 3, 4, 'img/Carpeta Messi.png'),
('Lapicera Bic', 'Lapicera clásica de tinta azul', 900, 'Lápices y lapiceras', 150, 50, 'img/Lacpicera Bic.png'),
('Lapicera Faber', 'Tinta azul · cuerpo transparente', 700, 'Lápices y lapiceras', 120, 50, 'img/Lapicera faber.png'),
('Lapiz', 'Lápiz negro HB', 600, 'Lápices y lapiceras', 200, 60, 'img/Lapiz.png'),
('Cartulinas moradas', 'Con brillo (glitter), color morado', 1400, 'Papeles y cartulinas', 50, 20, 'img/Carulina morada.png'),
('Cartulinas rosas', 'Lisa, color rosa pastel', 700, 'Papeles y cartulinas', 45, 20, 'img/Cartulina rosa.png'),
('Goma eva con brillo violeta', 'Para manualidades y trabajos escolares', 1300, 'Papeles y cartulinas', 25, 10, 'img/Cartulina Roja.png'),
('Set de lapices de colores', 'Faber-Castell · 12 colores + 3 lápices negros', 4800, 'Útiles y geometría', 20, 8, 'img/conjunto faber lapices de colores.png'),
('Marcadores Ezco', '12 marcadores triangulares · 6 neón y 6 pastel', 6800, 'Útiles y geometría', 18, 6, 'img/Conjunto fibrones.png'),
('Set de geometria', 'Pizzini · regla, escuadra y transportador', 9800, 'Útiles y geometría', 14, 5, 'img/Conjunto regla.png'),
('Mochila azul', 'Bolsillo delantero y bolsillo lateral de red', 15000, 'Cartucheras y mochilas', 6, 2, 'img/Mochila azul.png'),
('Mochila rosa', 'Degradé rosa y violeta · bolsillo delantero', 20100, 'Cartucheras y mochilas', 4, 2, 'img/Mochila.png'),
('Cartuchera Marvel', 'Rígida con cierre · héroes de Marvel', 31500, 'Cartucheras y mochilas', 8, 3, 'img/cartuchera Marvel.png');

INSERT INTO PROVEEDOR (nombre, telefono, email) VALUES
('Distribuidora Escolar Sur', '011-4301-2255', 'ventas@escolarsur.com.ar'),
('Juguetes del Plata', '011-4682-7710', 'pedidos@juguetesdelplata.com.ar'),
('Papelera Central', '011-4911-3088', 'contacto@papeleracentral.com.ar'),
('Mayorista Infantil Norte', '011-4743-5120', 'info@infantilnorte.com.ar'),
('Peluches Arcoíris', '011-4567-9034', 'ventas@peluchesarcoiris.com.ar');

INSERT INTO VENTA (fecha, total, id_empleado, id_cliente) VALUES
('2026-10-03', 26800, 2, 1),
('2026-10-08', 37800, 1, 2),
('2026-10-15', 33000, 2, 3),
('2026-10-22', 49600, 4, 4),
('2026-11-02', 51300, 1, 5),
('2026-11-10', 17100, 4, 1),
('2026-11-18', 29800, 2, 6),
('2026-11-21', 42800, 1, 7);

INSERT INTO DETALLE_VENTA (cantidad, precio, id_venta, id_producto) VALUES
(2, 4500, 1, 19),
(1, 16000, 1, 22),
(3, 600, 1, 27),
(1, 29000, 2, 11),
(2, 4400, 2, 10),
(1, 33000, 3, 7),
(1, 26800, 4, 2),
(1, 22800, 4, 1),
(1, 15000, 5, 34),
(1, 31500, 5, 36),
(1, 4800, 5, 31),
(5, 700, 6, 29),
(2, 6800, 6, 32),
(1, 11800, 7, 4),
(1, 18000, 7, 5),
(1, 21800, 8, 13),
(1, 21000, 8, 18);

INSERT INTO PROVEEDOR_PRODUCTO (id_proveedor, id_producto, precio_costo) VALUES
(1, 19, 2700), (1, 20, 5300), (1, 21, 2500), (1, 25, 540), (1, 26, 420), (1, 27, 360), (1, 31, 2900), (1, 32, 4100), (1, 33, 5900),
(2, 1, 13700), (2, 2, 16100), (2, 3, 14300), (2, 10, 2650), (2, 11, 17400), (2, 12, 3200), (2, 13, 13100), (2, 14, 8800), (2, 15, 14300),
(3, 19, 2850), (3, 22, 9600), (3, 23, 9300), (3, 24, 5350), (3, 28, 840), (3, 29, 420), (3, 30, 780),
(4, 4, 7100), (4, 5, 10800), (4, 6, 7800), (4, 16, 24800), (4, 17, 21600), (4, 18, 12600), (4, 34, 9000), (4, 35, 12050), (4, 36, 18900),
(5, 7, 19800), (5, 8, 9000), (5, 9, 13800);

INSERT INTO PEDIDO_COMPRA (fecha, id_proveedor) VALUES
('2026-09-15', 1),
('2026-09-28', 2),
('2026-10-10', 3),
('2026-10-25', 4),
('2026-11-12', 5),
('2026-11-20', 2);

INSERT INTO DETALLE_COMPRA (cantidad, precio_costo, id_compra, id_producto) VALUES
(100, 2700, 1, 19),
(50, 5300, 1, 20),
(200, 540, 1, 25),
(300, 360, 1, 27),
(10, 13700, 2, 1),
(12, 16100, 2, 2),
(40, 2650, 2, 10),
(15, 9600, 3, 22),
(10, 9300, 3, 23),
(80, 420, 3, 29),
(8, 9000, 4, 34),
(6, 12050, 4, 35),
(10, 18900, 4, 36),
(6, 19800, 5, 7),
(15, 9000, 5, 8),
(10, 13800, 5, 9),
(8, 13100, 6, 13),
(12, 8800, 6, 14),
(20, 3200, 6, 12);

SELECT nombre, precio, stock
FROM PRODUCTO;

SELECT nombre, precio
FROM PRODUCTO
WHERE precio > 20000;

SELECT nombre, precio
FROM PRODUCTO
WHERE precio BETWEEN 1000 AND 10000;

SELECT nombre, stock, stock_minimo
FROM PRODUCTO
WHERE stock <= stock_minimo;

SELECT *
FROM PRODUCTO
WHERE stock = 0;

SELECT *
FROM PRODUCTO
WHERE categoria = 'Juegos de mesa';

SELECT *
FROM PRODUCTO
WHERE nombre LIKE '%Carpeta%';

SELECT nombre, precio
FROM PRODUCTO
ORDER BY precio DESC;

SELECT categoria, COUNT(*) AS productos, SUM(stock) AS stock_total
FROM PRODUCTO
GROUP BY categoria;

SELECT *
FROM CLIENTE
ORDER BY apellido ASC;

SELECT *
FROM CLIENTE
WHERE apellido LIKE '%ez';

SELECT id_cliente, COUNT(*) AS compras
FROM VENTA
GROUP BY id_cliente
HAVING COUNT(*) > 1;

SELECT *
FROM VENTA
WHERE fecha BETWEEN '2026-11-01' AND '2026-11-30';

SELECT
    MAX(total) AS venta_maxima,
    MIN(total) AS venta_minima,
    AVG(total) AS venta_promedio
FROM VENTA;

SELECT id_producto, SUM(cantidad) AS unidades_vendidas
FROM DETALLE_VENTA
GROUP BY id_producto;

SELECT id_proveedor, COUNT(*) AS productos
FROM PROVEEDOR_PRODUCTO
GROUP BY id_proveedor;

SELECT id_proveedor, precio_costo
FROM PROVEEDOR_PRODUCTO
WHERE id_producto = 19;

SELECT *
FROM PEDIDO_COMPRA
WHERE id_proveedor = 2;

SELECT id_compra, SUM(cantidad * precio_costo) AS total_compra
FROM DETALLE_COMPRA
GROUP BY id_compra;

SELECT * FROM CLIENTE ORDER BY id_cliente DESC;
SELECT * FROM VENTA ORDER BY id_venta DESC;
SELECT * FROM DETALLE_VENTA ORDER BY id_detalle_venta DESC;
SELECT nombre, stock FROM PRODUCTO;
