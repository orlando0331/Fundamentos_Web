<?php
session_start();
require "./db/db.php";

$role      = $_SESSION['role'] ?? null;
$cartCount = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $cartCount += $item['cantidad'];
    }
}

$sql    = "SELECT * FROM productos";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Inicio</title>
    <link rel="stylesheet" href="styles.css">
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
            <li><a href="login.php">INICIA SESI&Oacute;N</a></li>
        <?php endif; ?>
        <li><a href="#productos">PRODUCTOS</a></li>
        <li><a href="info.php">INFORMACION EXTRA</a></li>
        <?php if ($role !== 'admin'): ?>
            <li>
                <a href="carrito.php" class="nav-carrito">
                    &#128722; <span><?php echo $cartCount; ?></span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</nav>

<?php if (isset($_GET['mensaje'])): ?>
    <p style="background:#eafaf1;color:#27ae60;text-align:center;padding:12px;font-size:14px;">
        <?php echo htmlspecialchars($_GET['mensaje']); ?>
    </p>
<?php endif; ?>

<div class="hero">
    <div class="hero-texto">
        <h1>Tecnolog&iacute;a para tu vida</h1>
        <p>Aud&iacute;fonos, smartwatches, laptops y m&aacute;s. Env&iacute;os a todo M&eacute;xico.</p>
        <a href="#productos" class="btn-hero">Ver productos</a>
    </div>
</div>

<section class="productos" id="productos">
    <h2>PRODUCTOS</h2>
    <div class="grid">
        <?php while ($p = mysqli_fetch_assoc($result)): ?>
            <a href="producto.php?id=<?php echo $p['id']; ?>" class="card">
                <div class="img-box">
                    <img src="<?php echo htmlspecialchars($p['foto']); ?>"
                         alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                </div>
                <div class="card-info">
                    <p class="card-nombre"><?php echo htmlspecialchars($p['nombre']); ?></p>
                    <p class="card-precio">$<?php echo number_format($p['precio'], 0, '.', ','); ?> MXN</p>
                    <span class="card-badge <?php echo $p['disponibilidad'] === 'disponible' ? 'badge-ok' : 'badge-no'; ?>">
                        <?php echo $p['disponibilidad'] === 'disponible' ? 'En stock' : 'Agotado'; ?>
                    </span>
                </div>
            </a>
        <?php endwhile; ?>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop &mdash; Jos&eacute; Orlando Juarez Ram&iacute;rez | UASLP</p>
</footer>

</body>
</html>
