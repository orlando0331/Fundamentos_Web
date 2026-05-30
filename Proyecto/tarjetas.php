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
$result  = mysqli_query($conn, "SELECT * FROM tarjetas WHERE usuario_id=$uid");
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
    <title>tecnoShop - Mis Tarjetas</title>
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

<section class="cuenta-section">
    <h2>Mis Tarjetas</h2>

    <?php if (isset($_GET['mensaje'])): ?>
        <p style="color:#27ae60;font-size:14px;margin-bottom:16px;"><?php echo htmlspecialchars($_GET['mensaje']); ?></p>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <div class="cuenta-contenedor">
        <div class="cuenta-sidebar">
            <button class="sidebar-btn activo" onclick="mostrarTab('agregar', this)">Agregar tarjeta</button>
            <button class="sidebar-btn"        onclick="mostrarTab('lista',   this)">Mis tarjetas</button>
            <a href="cuenta.php" class="sidebar-btn" style="display:block;text-decoration:none;color:#444;">
                Volver a mi cuenta
            </a>
        </div>

        <div class="cuenta-panel">

            <!-- Agregar tarjeta -->
            <div class="tab" id="tab-agregar">
                <h3>Agregar nueva tarjeta</h3>
                <form action="./db/insertTarjeta.php" method="POST">
                    <div class="campos-dobles">
                        <div class="campo">
                            <label>Tipo de tarjeta</label>
                            <select name="tipo">
                                <option value="debito">Debito</option>
                                <option value="credito">Credito</option>
                            </select>
                        </div>
                        <div class="campo">
                            <label>Banco</label>
                            <input type="text" name="banco" placeholder="Ej. BBVA, Santander">
                        </div>
                    </div>
                    <div class="campo">
                        <label>Nombre del titular</label>
                        <input type="text" name="titular" placeholder="Como aparece en la tarjeta" required>
                    </div>
                    <div class="campos-dobles">
                        <div class="campo">
                            <label>Numero de tarjeta</label>
                            <input type="text" name="numero" placeholder="**** **** **** 1234"
                                   maxlength="19" required
                                   oninput="this.value=this.value.replace(/[^0-9 ]/g,'')">
                            <small style="color:#888;font-size:11px;">Solo guardamos los ultimos 4 digitos</small>
                        </div>
                        <div class="campo">
                            <label>Vencimiento (MM/AAAA)</label>
                            <input type="text" name="vencimiento" placeholder="Ej. 08/2027" maxlength="7">
                        </div>
                    </div>
                    <button type="submit" class="btn">Guardar tarjeta</button>
                </form>
            </div>

            <!-- Lista de tarjetas -->
            <div class="tab oculto" id="tab-lista">
                <h3>Tarjetas guardadas</h3>
                <div class="admin-lista">
                    <?php if (mysqli_num_rows($result) === 0): ?>
                        <p class="carrito-vacio">No tienes tarjetas guardadas.</p>
                    <?php else: ?>
                        <?php while ($t = mysqli_fetch_assoc($result)): ?>
                            <div class="admin-item">
                                <div class="admin-item-info">
                                    <span class="admin-item-nombre">
                                        <?php echo $t['tipo'] === 'credito' ? '&#128179; Credito' : '&#128179; Debito'; ?>
                                        &mdash; **** **** **** <?php echo $t['ultimos4']; ?>
                                    </span>
                                    <span class="admin-item-cat">
                                        <?php echo htmlspecialchars($t['titular']); ?>
                                        &middot; <?php echo htmlspecialchars($t['banco']); ?>
                                        &middot; Vence: <?php echo htmlspecialchars($t['vencimiento']); ?>
                                    </span>
                                </div>
                                <button onclick="if(confirm('Eliminar esta tarjeta?')) window.location.href='./db/deleteTarjeta.php?id=<?php echo $t['id']; ?>'"
                                        class="btn btn-danger admin-btn-edit">Eliminar</button>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop - Jose Orlando Juarez Ramirez | UASLP</p>
</footer>

<script>
    function mostrarTab(nombre, btn) {
        document.querySelectorAll('.tab').forEach(t => t.classList.add('oculto'));
        document.querySelectorAll('.sidebar-btn').forEach(b => b.classList.remove('activo'));
        document.getElementById('tab-' + nombre).classList.remove('oculto');
        btn.classList.add('activo');
    }
</script>

</body>
</html>
