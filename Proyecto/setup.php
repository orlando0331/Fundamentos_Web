<?php
// Ejecutar UNA SOLA VEZ: http://localhost/tecnoshop/setup.php
header('Content-Type: text/html; charset=utf-8');

$host = "127.0.0.1";
$user = "root";
$pass = "";

$conn = mysqli_connect($host, $user, $pass, "", 3306);
if (!$conn) die("<b>Error:</b> " . mysqli_connect_error());

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS tecnoshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, "tecnoshop");
mysqli_set_charset($conn, "utf8mb4");

// Desactivar FK para poder eliminar tablas sin conflictos
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
mysqli_query($conn, "DROP TABLE IF EXISTS pedido_items");
mysqli_query($conn, "DROP TABLE IF EXISTS tarjetas");
mysqli_query($conn, "DROP TABLE IF EXISTS pedidos");
mysqli_query($conn, "DROP TABLE IF EXISTS productos");
mysqli_query($conn, "DROP TABLE IF EXISTS categorias");
mysqli_query($conn, "DROP TABLE IF EXISTS users");
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// ── 1. USERS ─────────────────────────────────────────────
mysqli_query($conn, "CREATE TABLE users (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nombre    VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) DEFAULT '',
    email     VARCHAR(200) NOT NULL UNIQUE,
    password  VARCHAR(100) NOT NULL,
    role      ENUM('admin','cliente') DEFAULT 'cliente',
    calle     VARCHAR(200) DEFAULT '',
    numero    VARCHAR(50)  DEFAULT '',
    colonia   VARCHAR(150) DEFAULT '',
    cp        VARCHAR(20)  DEFAULT '',
    ciudad    VARCHAR(150) DEFAULT '',
    estado    VARCHAR(150) DEFAULT '',
    pais      VARCHAR(100) DEFAULT 'Mexico'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ── 2. CATEGORIAS ─────────────────────────────────────────
mysqli_query($conn, "CREATE TABLE categorias (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    descripcion VARCHAR(300) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ── 3. PRODUCTOS ──────────────────────────────────────────
mysqli_query($conn, "CREATE TABLE productos (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    nombre         VARCHAR(200) NOT NULL,
    precio         DECIMAL(10,2) NOT NULL,
    foto           VARCHAR(300) DEFAULT '',
    categoria      VARCHAR(100) DEFAULT '',
    color          VARCHAR(100) DEFAULT '',
    disponibilidad ENUM('disponible','agotado') DEFAULT 'disponible',
    descripcion    TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ── 4. PEDIDOS ────────────────────────────────────────────
mysqli_query($conn, "CREATE TABLE pedidos (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    subtotal   DECIMAL(10,2) DEFAULT 0,
    envio      DECIMAL(10,2) DEFAULT 150,
    total      DECIMAL(10,2) DEFAULT 0,
    estado     ENUM('pendiente','completado','cancelado') DEFAULT 'completado',
    fecha      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ── 5. TARJETAS ───────────────────────────────────────────
mysqli_query($conn, "CREATE TABLE tarjetas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT NOT NULL,
    tipo        ENUM('debito','credito') DEFAULT 'debito',
    titular     VARCHAR(100) NOT NULL,
    ultimos4    VARCHAR(4)   NOT NULL,
    banco       VARCHAR(100) DEFAULT '',
    vencimiento VARCHAR(7)   DEFAULT '',
    FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// ── DATOS INICIALES ───────────────────────────────────────

// Admin
mysqli_query($conn, "INSERT INTO users (nombre, apellidos, email, password, role)
    VALUES ('Administrador', '', 'admin@tecnoshop.com', 'admin1234', 'admin')");

// Categorias
$cats = [
    ["Audifonos",   "Audifonos inalambricos, over-ear y deportivos"],
    ["Smartwatch",  "Relojes inteligentes y wearables"],
    ["Laptops",     "Computadoras portatiles"],
    ["Telefonos",   "Smartphones y celulares"],
    ["Cargadores",  "Cargadores inalambricos y cables"],
    ["Drones",      "Drones con camara y accesorios"],
];
foreach ($cats as $c) {
    mysqli_query($conn, "INSERT INTO categorias (nombre, descripcion) VALUES ('$c[0]', '$c[1]')");
}

// Productos
$prods = [
    ["Apple Smartwatch",           4500,  "imagenes/Smartwatch.jpg",              "Smartwatch", "Negro, Plateado", "disponible", "Smartwatch con monitor de salud, GPS integrado y resistencia al agua. Bateria de 18 horas."],
    ["MacBook Laptop",             28000, "imagenes/Macbook.jpg",                 "Laptops",    "Gris espacial",   "disponible", "Laptop ultradelgada con chip M2, 8 GB RAM, 256 GB SSD. Hasta 18 horas de bateria."],
    ["Drone",                      3500,  "imagenes/drone.png",                   "Drones",     "Negro",           "disponible", "Drone con camara 4K, estabilizador de 3 ejes y 30 minutos de vuelo."],
    ["iPhone 15 Pro",              22000, "imagenes/iphone.jpg",                  "Telefonos",  "Negro, Titanio",  "disponible", "iPhone con chip A17 Pro, camara de 48 MP con zoom optico 5x."],
    ["Audifonos Inalambricos Pro", 1200,  "imagenes/audifonos_air.jpg",           "Audifonos",  "Blanco, Negro",   "disponible", "Sonido de alta fidelidad, cancelacion de ruido activa y 24 horas de bateria."],
    ["Audifonos Over-Ear",         2500,  "imagenes/auidifones_ear.jpg",          "Audifonos",  "Negro, Rojo",     "disponible", "Graves profundos, cancelacion de ruido premium y 40 horas de bateria."],
    ["Cargador Inalambrico",       450,   "imagenes/cargador_inalambrico.jpg",    "Cargadores", "Blanco",          "disponible", "Carga rapida 15W, compatible con MagSafe y Qi."],
    ["Smartwatch Deportivo",       3200,  "imagenes/Smartwatch_deportivojpg.jpg", "Smartwatch", "Azul, Negro",     "agotado",    "Monitor cardiaco, GPS, resistente al agua hasta 50m."],
];
foreach ($prods as $p) {
    mysqli_query($conn, "INSERT INTO productos (nombre, precio, foto, categoria, color, disponibilidad, descripcion)
        VALUES ('$p[0]', $p[1], '$p[2]', '$p[3]', '$p[4]', '$p[5]', '$p[6]')");
}

mysqli_close($conn);
echo '<h2 style="font-family:sans-serif;color:green">OK - Base de datos tecnoshop creada con 5 tablas.</h2>';
echo '<ul style="font-family:sans-serif"><li>users</li><li>categorias</li><li>productos</li><li>pedidos</li><li>tarjetas</li></ul>';
echo '<p style="font-family:sans-serif">Ya puedes <a href="index.php">ir al sitio</a>.</p>';
?>
