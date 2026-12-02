-- Estructura de la base de Alomer: tablas, claves primarias (PK) y foráneas (FK).
-- Importar primero este archivo y después insert.sql. Ojo: empieza borrando la base.
DROP DATABASE IF EXISTS jugueteria_libreria_v3;

CREATE DATABASE jugueteria_libreria_v3;

USE jugueteria_libreria_v3;

SHOW DATABASES;

CREATE TABLE CLIENTE (
    id_cliente   INT AUTO_INCREMENT,
    nombre       VARCHAR(50) NOT NULL,
    apellido     VARCHAR(50) NOT NULL,
    email        VARCHAR(100) NOT NULL,
    dni          VARCHAR(8) NOT NULL,
    direccion    VARCHAR(150) NOT NULL,
    clave        VARCHAR(255) NOT NULL,
    rol          VARCHAR(20) NOT NULL DEFAULT 'usuario',
    PRIMARY KEY (id_cliente),
    UNIQUE (email),
    UNIQUE (dni),
    CHECK (rol IN ('usuario', 'admin'))
);

CREATE TABLE EMPLEADO (
    id_empleado  INT AUTO_INCREMENT,
    nombre       VARCHAR(50) NOT NULL,
    apellido     VARCHAR(50) NOT NULL,
    puesto       VARCHAR(50),
    PRIMARY KEY (id_empleado)
);

CREATE TABLE USUARIO (
    id_usuario   INT AUTO_INCREMENT,
    email        VARCHAR(100) NOT NULL,
    clave        VARCHAR(255) NOT NULL,
    rol          VARCHAR(20) NOT NULL,
    id_empleado  INT NOT NULL,
    PRIMARY KEY (id_usuario),
    UNIQUE (email),
    UNIQUE (id_empleado),
    FOREIGN KEY (id_empleado) REFERENCES EMPLEADO(id_empleado)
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
    activo       TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id_producto),
    CHECK (stock >= 0)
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
