<?php session_start(); require "./db/db.php";
$role      = $_SESSION['role'] ?? null;
$cartCount = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) $cartCount += $item['cantidad'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Informacion Extra</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .info-section   { flex:1; background:#f7f7f7; padding:40px 20px 60px; }
        .info-grid      { display:grid; grid-template-columns:repeat(2,1fr); gap:24px; max-width:900px; margin:0 auto 40px; }
        .info-card      { background:#fff; border:1px solid #e0e0e0; border-radius:10px; padding:28px 24px; }
        .info-card h3   { font-size:15px; font-weight:800; color:#222; margin-bottom:12px;
                          padding-bottom:8px; border-bottom:2px solid #222; display:inline-block; }
        .info-card p, .info-card li { font-size:13px; color:#555; line-height:1.7; }
        .info-card ul   { padding-left:18px; }
        .info-titulo    { text-align:center; font-size:22px; font-weight:800; color:#222; margin-bottom:8px; }
        .info-subtitulo { text-align:center; font-size:14px; color:#888; margin-bottom:32px; }
        .horario-fila   { display:flex; justify-content:space-between; padding:6px 0;
                          border-bottom:1px solid #f0f0f0; font-size:13px; color:#555; }
        .horario-fila:last-child { border-bottom:none; }
        .mapa-placeholder { background:#e8e8e8; border-radius:8px; height:160px;
                            display:flex; align-items:center; justify-content:center;
                            color:#888; font-size:13px; margin-top:12px; }
        @media(max-width:700px){ .info-grid{ grid-template-columns:1fr; } }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">TecnoShop</a>
    <ul>
        <?php if ($role === 'admin'): ?>
            <li><a href="admin.php">PANEL ADMIN</a></li>
        <?php elseif ($role === 'cliente'): ?>
            <li><a href="cuenta.php">MI CUENTA</a></li>
        <?php else: ?>
            <li><a href="login.php">INICIA SESION</a></li>
        <?php endif; ?>
        <li><a href="index.php#productos">PRODUCTOS</a></li>
        <li><a href="info.php">INFORMACION EXTRA</a></li>
        <?php if ($role !== 'admin'): ?>
            <li><a href="carrito.php" class="nav-carrito">&#128722; <span><?php echo $cartCount; ?></span></a></li>
        <?php endif; ?>
    </ul>
</nav>

<section class="info-section">
    <h2 class="info-titulo">Sobre tecnoShop</h2>
    <p class="info-subtitulo">Tu tienda de tecnologia de confianza en San Luis Potosi</p>

    <div class="info-grid">

        <!-- Quienes somos -->
        <div class="info-card">
            <h3>Quienes somos</h3>
            <p>tecnoShop es una tienda especializada en productos tecnologicos de alta calidad.
               Ofrecemos audifonos, smartwatches, laptops, telefonos y mucho mas a los mejores
               precios del mercado. Nuestro compromiso es brindarte la mejor experiencia de compra,
               tanto en linea como en nuestra tienda fisica.</p>
        </div>

        <!-- Servicios -->
        <div class="info-card">
            <h3>Nuestros Servicios</h3>
            <ul>
                <li>Venta de productos tecnologicos nuevos</li>
                <li>Envios a todo Mexico</li>
                <li>Garantia en todos nuestros productos</li>
                <li>Asesoria personalizada en tienda</li>
                <li>Soporte tecnico post-venta</li>
                <li>Cambios y devoluciones en 30 dias</li>
            </ul>
        </div>

        <!-- Tienda fisica -->
        <div class="info-card">
            <h3>Visita nuestra Tienda Fisica</h3>
            <p><strong>Direccion:</strong><br>
               Av. Universidad No. 100, Col. Centro<br>
               San Luis Potosi, SLP, C.P. 78000</p>
            <br>
            <p><strong>Telefono:</strong> (444) 123-4567</p>
            <p><strong>Correo:</strong> contacto@tecnoshop.com</p>
            <div class="mapa-placeholder">Av. Universidad 100, San Luis Potosi, SLP</div>
        </div>

        <!-- Horarios -->
        <div class="info-card">
            <h3>Horarios de Atencion</h3>
            <div class="horario-fila"><span>Lunes - Viernes</span><span>9:00 am - 8:00 pm</span></div>
            <div class="horario-fila"><span>Sabado</span><span>10:00 am - 6:00 pm</span></div>
            <div class="horario-fila"><span>Domingo</span><span>11:00 am - 4:00 pm</span></div>
            <br>
            <p>Atencion en linea disponible las 24 horas a traves de nuestra tienda web.</p>
        </div>

        <!-- Envios -->
        <div class="info-card">
            <h3>Politica de Envios</h3>
            <ul>
                <li>Envios a todo Mexico por $150 MXN</li>
                <li>Tiempo de entrega: 3 a 5 dias habiles</li>
                <li>Rastreo de paquete incluido</li>
                <li>Empaque seguro y protegido</li>
                <li>Seguro contra danos en transporte</li>
            </ul>
        </div>

        <!-- Garantia -->
        <div class="info-card">
            <h3>Garantia y Devoluciones</h3>
            <ul>
                <li>Garantia minima de 6 meses en todos los productos</li>
                <li>Devolucion sin preguntas en 30 dias</li>
                <li>Cambio inmediato por producto defectuoso</li>
                <li>Reparaciones con tecnicos certificados</li>
                <li>Soporte via correo y telefono</li>
            </ul>
        </div>

    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop - Jose Orlando Juarez Ramirez | UASLP</p>
</footer>

</body>
</html>
