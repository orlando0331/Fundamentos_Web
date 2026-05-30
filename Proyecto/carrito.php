<?php
session_start();
require "./db/db.php";

$role    = $_SESSION['role'] ?? null;
$carrito = $_SESSION['carrito'] ?? [];

$subtotal = 0;
foreach ($carrito as $item) {
    $subtotal += $item['precio'] * $item['cantidad'];
}
$envio     = count($carrito) > 0 ? 150 : 0;
$total     = $subtotal + $envio;
$cartCount = array_sum(array_column($carrito, 'cantidad'));

// Tarjetas guardadas del usuario (si esta logueado)
$tarjetas = [];
if (isset($_SESSION['id'])) {
    $uid = (int)$_SESSION['id'];
    $res = mysqli_query($conn, "SELECT * FROM tarjetas WHERE usuario_id=$uid");
    while ($t = mysqli_fetch_assoc($res)) {
        $tarjetas[] = $t;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Carrito</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .pago-section   { margin-top:16px; border-top:1px solid #e0e0e0; padding-top:14px; }
        .pago-titulo    { font-size:13px; font-weight:700; color:#222; margin-bottom:10px; }
        .tarjeta-opcion { display:flex; align-items:center; gap:10px; padding:8px 10px;
                          border:1px solid #e0e0e0; border-radius:8px; margin-bottom:8px;
                          cursor:pointer; font-size:13px; }
        .tarjeta-opcion input[type=radio] { accent-color:#222; }
        .tarjeta-opcion:has(input:checked) { border-color:#222; background:#f9f9f9; }
        .nueva-tarjeta  { display:none; margin-top:10px; padding:14px;
                          border:1px dashed #ccc; border-radius:8px; }
        .nueva-tarjeta .campo { margin-bottom:10px; }
        .nueva-tarjeta label  { font-size:11px; font-weight:600; color:#444; display:block; margin-bottom:3px; }
        .nueva-tarjeta input, .nueva-tarjeta select {
            width:100%; padding:8px 10px; font-size:13px;
            border:1px solid #ddd; border-radius:6px; font-family:inherit; }
        .link-nueva     { font-size:12px; color:#222; text-decoration:underline;
                          cursor:pointer; display:inline-block; margin-top:4px; }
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
        <li>
            <a href="carrito.php" class="nav-carrito">
                &#128722; <span><?php echo $cartCount; ?></span>
            </a>
        </li>
    </ul>
</nav>

<section class="carrito-section">
    <h2>Mi Carrito</h2>
    <?php if (isset($_GET['error'])): ?>
        <p class="error-msg" style="margin-bottom:12px;"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <div class="carrito-contenedor">

        <!-- Lista de productos -->
        <div class="carrito-lista">
            <?php if (empty($carrito)): ?>
                <p class="carrito-vacio">
                    Tu carrito esta vacio. <a href="index.php#productos">Ver productos</a>
                </p>
            <?php else: ?>
                <?php foreach ($carrito as $i => $item): ?>
                    <div class="carrito-item">
                        <div class="item-img">
                            <img src="<?php echo htmlspecialchars($item['foto']); ?>"
                                 alt="<?php echo htmlspecialchars($item['nombre']); ?>">
                        </div>
                        <div class="item-info">
                            <p class="item-nombre"><?php echo htmlspecialchars($item['nombre']); ?></p>
                            <p class="item-detalle">Color: <?php echo htmlspecialchars($item['color']); ?></p>
                            <p class="item-detalle">Cantidad: <?php echo $item['cantidad']; ?></p>
                            <p class="item-precio">
                                $<?php echo number_format($item['precio'] * $item['cantidad'], 2, '.', ','); ?> MXN
                            </p>
                        </div>
                        <a href="./db/removeFromCart.php?index=<?php echo $i; ?>" class="btn-quitar">&#10005;</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Resumen -->
        <div class="carrito-resumen">
            <h3>Resumen del pedido</h3>

            <div class="resumen-fila">
                <span>Subtotal</span>
                <span>$<?php echo number_format($subtotal, 2, '.', ','); ?> MXN</span>
            </div>
            <div class="resumen-fila">
                <span>Costo de envio</span>
                <span>$<?php echo number_format($envio, 2, '.', ','); ?> MXN</span>
            </div>
            <div class="resumen-fila total">
                <span>Total</span>
                <span>$<?php echo number_format($total, 2, '.', ','); ?> MXN</span>
            </div>

            <?php if (!empty($carrito)): ?>

                <!-- ===== METODO DE PAGO ===== -->
                <div class="pago-section">
                    <p class="pago-titulo">&#128179; Metodo de pago</p>

                    <?php if (!isset($_SESSION['id'])): ?>
                        <!-- Usuario no logueado -->
                        <p style="font-size:12px;color:#888;">
                            <a href="login.php" style="color:#222;font-weight:700;">Inicia sesion</a>
                            para usar tus tarjetas guardadas.
                        </p>

                    <?php elseif (!empty($tarjetas)): ?>
                        <!-- Tarjetas guardadas -->
                        <?php foreach ($tarjetas as $t): ?>
                            <label class="tarjeta-opcion">
                                <input type="radio" name="tarjeta" value="<?php echo $t['id']; ?>">
                                <span>
                                    &#128179;
                                    <?php echo ucfirst($t['tipo']); ?> ****<?php echo $t['ultimos4']; ?>
                                    &mdash; <?php echo htmlspecialchars($t['banco']); ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                        <span class="link-nueva" onclick="toggleNueva()">+ Usar otra tarjeta</span>

                    <?php else: ?>
                        <!-- Sin tarjetas guardadas -->
                        <p style="font-size:12px;color:#888;margin-bottom:8px;">
                            No tienes tarjetas guardadas.
                        </p>
                        <span class="link-nueva" onclick="toggleNueva()">+ Agregar tarjeta</span>
                    <?php endif; ?>

                    <!-- Formulario nueva tarjeta (visible al hacer clic) -->
                    <?php if (isset($_SESSION['id'])): ?>
                    <div class="nueva-tarjeta" id="nuevaTarjeta">
                        <form action="./db/insertTarjeta.php" method="POST">
                            <div style="display:flex;gap:10px;">
                                <div class="campo" style="flex:1;">
                                    <label>Tipo</label>
                                    <select name="tipo">
                                        <option value="debito">Debito</option>
                                        <option value="credito">Credito</option>
                                    </select>
                                </div>
                                <div class="campo" style="flex:2;">
                                    <label>Banco</label>
                                    <input type="text" name="banco" placeholder="Ej. BBVA">
                                </div>
                            </div>
                            <div class="campo">
                                <label>Titular</label>
                                <input type="text" name="titular" placeholder="Nombre en la tarjeta" required>
                            </div>
                            <div style="display:flex;gap:10px;">
                                <div class="campo" style="flex:2;">
                                    <label>Numero de tarjeta</label>
                                    <input type="text" name="numero" placeholder="**** **** **** 1234"
                                           maxlength="19" required
                                           oninput="this.value=this.value.replace(/[^0-9 ]/g,'')">
                                </div>
                                <div class="campo" style="flex:1;">
                                    <label>Vencimiento</label>
                                    <input type="text" name="vencimiento" placeholder="MM/AAAA" maxlength="7">
                                </div>
                            </div>
                            <button type="submit" class="btn" style="margin-top:4px;">Guardar tarjeta</button>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
                <!-- ============================= -->

                <p class="error-msg" id="errorPago" style="min-height:16px;"></p>
                <button onclick="validarPago()" class="btn" style="margin-top:4px;">
                    Finalizar compra
                </button>
                <button onclick="if(confirm('Eliminar todo el pedido?')) window.location.href='./db/clearCart.php'"
                        class="btn btn-danger" style="margin-top:8px;">
                    Eliminar pedido
                </button>

            <?php endif; ?>
        </div>

    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop - Jose Orlando Juarez Ramirez | UASLP</p>
</footer>

<script>
    const logueado    = <?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>;
    const tieneTarjetas = <?php echo !empty($tarjetas) ? 'true' : 'false'; ?>;

    function toggleNueva() {
        const div = document.getElementById('nuevaTarjeta');
        div.style.display = div.style.display === 'block' ? 'none' : 'block';
    }

    function validarPago() {
        const error = document.getElementById('errorPago');
        error.textContent = '';

        // Usuario no logueado
        if (!logueado) {
            error.textContent = 'Debes iniciar sesion para finalizar la compra.';
            return;
        }

        // Tiene tarjetas guardadas pero ninguna seleccionada
        if (tieneTarjetas) {
            const seleccionada = document.querySelector('input[name="tarjeta"]:checked');
            if (!seleccionada) {
                error.textContent = 'Selecciona una tarjeta para continuar.';
                return;
            }
        } else {
            // No tiene tarjetas — debe agregar una primero
            error.textContent = 'Debes agregar una tarjeta antes de finalizar la compra.';
            // Abrir el formulario de nueva tarjeta automaticamente
            const div = document.getElementById('nuevaTarjeta');
            if (div) div.style.display = 'block';
            return;
        }

        // Todo OK — ir al checkout
        window.location.href = './db/checkout.php';
    }
</script>

</body>
</html>
