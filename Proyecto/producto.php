<?php
session_start();
require "./db/db.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id     = (int)$_GET["id"];
$sql    = "SELECT * FROM productos WHERE id=$id";
$result = mysqli_query($conn, $sql);
$p      = mysqli_fetch_assoc($result);

if (!$p) {
    header("Location: index.php");
    exit;
}

$role      = $_SESSION['role'] ?? null;
$colores   = $p['color'] ? explode(',', $p['color']) : ['Negro'];
$cartCount = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $cartCount += $item['cantidad'];
    }
}

$colores_hex = [
    'Negro'       => '#222', 'Blanco'        => '#fff',
    'Gris'        => '#aaa', 'Gris espacial' => '#555',
    'Azul'        => '#2980b9', 'Rojo'        => '#c0392b',
    'Plateado'    => '#bdc3c7', 'Titanio'     => '#8d99ae',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - <?php echo htmlspecialchars($p['nombre']); ?></title>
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
        <li><a href="index.php#productos">PRODUCTOS</a></li>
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

<section class="detalle">
    <div class="detalle-box">
        <div class="detalle-img">
            <img src="<?php echo htmlspecialchars($p['foto']); ?>"
                 alt="<?php echo htmlspecialchars($p['nombre']); ?>">
        </div>
        <div class="detalle-info">
            <p class="detalle-categoria"><?php echo htmlspecialchars($p['categoria']); ?></p>
            <h1 class="detalle-nombre"><?php echo htmlspecialchars($p['nombre']); ?></h1>
            <p class="detalle-precio">$<?php echo number_format($p['precio'], 0, '.', ','); ?> MXN</p>
            <p class="detalle-disponibilidad <?php echo $p['disponibilidad'] === 'disponible' ? 'disponible' : 'agotado'; ?>">
                <?php echo $p['disponibilidad'] === 'disponible' ? '&#10004; En stock' : '&#10006; Agotado'; ?>
            </p>
            <p class="detalle-desc"><?php echo htmlspecialchars($p['descripcion']); ?></p>

            <form action="./db/addToCart.php" method="POST">
                <input type="hidden" name="id"    value="<?php echo $p['id']; ?>">
                <input type="hidden" name="color" id="colorInput"
                       value="<?php echo htmlspecialchars(trim($colores[0])); ?>">

                <div class="detalle-color">
                    <p class="campo-label">Color:</p>
                    <div class="colores">
                        <?php foreach ($colores as $i => $color):
                            $color = trim($color);
                            $hex   = $colores_hex[$color] ?? '#ccc';
                        ?>
                            <button type="button"
                                    class="color-btn <?php echo $i === 0 ? 'activo' : ''; ?>"
                                    style="background:<?php echo $hex; ?>;border:2px solid #ccc;"
                                    title="<?php echo $color; ?>"
                                    onclick="seleccionarColor(this,'<?php echo $color; ?>')">
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <span id="colorTexto"><?php echo htmlspecialchars(trim($colores[0])); ?></span>
                </div>

                <div class="detalle-cantidad" style="margin:12px 0;">
                    <p class="campo-label">Cantidad:</p>
                    <input type="number" name="cantidad" value="1" min="1"
                           style="width:80px;padding:8px 10px;border:1px solid #ddd;border-radius:6px;font-size:14px;">
                </div>

                <?php if ($p['disponibilidad'] === 'disponible'): ?>
                    <button type="submit" class="btn">A&ntilde;adir al carrito</button>
                <?php else: ?>
                    <button type="button" class="btn btn-gris" disabled>Agotado</button>
                <?php endif; ?>
            </form>

            <a href="index.php#productos" class="link-volver">&#8592; Volver al cat&aacute;logo</a>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop &mdash; Jos&eacute; Orlando Juarez Ram&iacute;rez | UASLP</p>
</footer>

<script>
    function seleccionarColor(btn, nombre) {
        document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('activo'));
        btn.classList.add('activo');
        document.getElementById('colorTexto').textContent = nombre;
        document.getElementById('colorInput').value = nombre;
    }
</script>

</body>
</html>
