<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php?error=Debes iniciar sesion"); exit;
}
if ($_SESSION['role'] === 'admin') {
    header("Location: admin.php"); exit;
}
require "./db/db.php";

$uid     = (int)$_SESSION['id'];
$pedidos = mysqli_query($conn, "SELECT * FROM pedidos WHERE usuario_id=$uid ORDER BY fecha DESC");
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
    <title>tecnoShop - Mis Pedidos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">TecnoShop</a>
    <ul>
        <li><a href="cuenta.php">MI CUENTA</a></li>
        <li><a href="index.php#productos">PRODUCTOS</a></li>
        <li><a href="info.php">INFORMACION EXTRA</a></li>
        <li><a href="carrito.php" class="nav-carrito">&#128722; <span><?php echo $cartCount; ?></span></a></li>
    </ul>
</nav>

<section class="carrito-section">
    <h2>Mis Pedidos</h2>

    <?php if (isset($_GET['mensaje'])): ?>
        <p style="background:#eafaf1;color:#27ae60;padding:12px;border-radius:8px;font-size:14px;margin-bottom:16px;">
            <?php echo htmlspecialchars($_GET['mensaje']); ?>
        </p>
    <?php endif; ?>

    <?php if (mysqli_num_rows($pedidos) === 0): ?>
        <p class="carrito-vacio">Aun no tienes pedidos. <a href="index.php#productos">Ver productos</a></p>
    <?php else: ?>
        <?php while ($p = mysqli_fetch_assoc($pedidos)): ?>
            <div style="background:#fff;border:1px solid #e0e0e0;border-radius:10px;padding:24px;margin-bottom:16px;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                    <div>
                        <p style="font-weight:800;font-size:15px;color:#222;">Pedido #<?php echo $p['id']; ?></p>
                        <p style="font-size:12px;color:#888;"><?php echo $p['fecha']; ?></p>
                    </div>
                    <span style="background:#eafaf1;color:#27ae60;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:700;">
                        <?php echo ucfirst($p['estado']); ?>
                    </span>
                </div>
                <hr style="border:none;border-top:1px solid #f0f0f0;margin:14px 0;">
                <div style="display:flex;justify-content:flex-end;flex-direction:column;gap:4px;text-align:right;">
                    <p style="font-size:13px;color:#777;">Subtotal: $<?php echo number_format($p['subtotal'],2,'.',','); ?> MXN</p>
                    <p style="font-size:13px;color:#777;">Envio: $<?php echo number_format($p['envio'],2,'.',','); ?> MXN</p>
                    <p style="font-size:16px;font-weight:800;color:#222;">Total: $<?php echo number_format($p['total'],2,'.',','); ?> MXN</p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>

    <p style="margin-top:16px;"><a href="cuenta.php" class="link-volver">&#8592; Volver a mi cuenta</a></p>
</section>

<footer>
    <p>&copy; 2026 tecnoShop - Jose Orlando Juarez Ramirez | UASLP</p>
</footer>

</body>
</html>
