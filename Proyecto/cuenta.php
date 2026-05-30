<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php?error=Debes iniciar sesión");
    exit;
}
if ($_SESSION['role'] === 'admin') {
    header("Location: admin.php");
    exit;
}
require "./db/db.php";

$id     = (int)$_SESSION['id'];
$sql    = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $sql);
$user   = mysqli_fetch_assoc($result);

$cartCount = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $cartCount += $item['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Mi Cuenta</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">TecnoShop</a>
    <ul>
        <li><a href="cuenta.php">MI CUENTA</a></li>
        <li><a href="index.php#productos">PRODUCTOS</a></li>
        <li><a href="info.php">INFORMACION EXTRA</a></li>
        <li>
            <a href="carrito.php" class="nav-carrito">
                🛒 <span><?php echo $cartCount; ?></span>
            </a>
        </li>
    </ul>
</nav>

<section class="cuenta-section">
    <h2>Mi Cuenta</h2>

    <?php if (isset($_GET['mensaje'])): ?>
        <p style="color:#27ae60;font-size:14px;margin-bottom:16px;">
            <?php echo htmlspecialchars($_GET['mensaje']); ?>
        </p>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <div class="cuenta-contenedor">

        <div class="cuenta-sidebar">
            <button class="sidebar-btn activo" onclick="mostrarTab('info', this)">Informacion personal</button>
            <button class="sidebar-btn"        onclick="mostrarTab('direccion', this)">Direccion de envio</button>
            <a href="historial.php"
               class="sidebar-btn"
               style="display:block;text-align:left;text-decoration:none;color:#444;">
                Mis Pedidos
            </a>
            <a href="tarjetas.php"
               class="sidebar-btn"
               style="display:block;text-align:left;text-decoration:none;color:#444;">
                Mis Tarjetas
            </a>
            <a href="./db/logout.php"
               class="sidebar-btn btn-salir"
               style="display:block;text-align:left;text-decoration:none;color:#c0392b;">
                Cerrar sesión
            </a>
        </div>

        <div class="cuenta-panel">

            <!-- Información personal -->
            <div class="tab" id="tab-info">
                <h3>Información personal</h3>
                <form action="./db/updateCuenta.php" method="POST">
                    <div class="campo">
                        <label>Nombre</label>
                        <input type="text" name="nombre"
                               value="<?php echo htmlspecialchars($user['nombre']); ?>" required>
                    </div>
                    <div class="campo">
                        <label>Apellidos</label>
                        <input type="text" name="apellidos"
                               value="<?php echo htmlspecialchars($user['apellidos']); ?>">
                    </div>
                    <div class="campo">
                        <label>Correo electrónico</label>
                        <input type="email" name="email"
                               value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <!-- campos dirección ocultos para no perder datos -->
                    <input type="hidden" name="calle"   value="<?php echo htmlspecialchars($user['calle']); ?>">
                    <input type="hidden" name="numero"  value="<?php echo htmlspecialchars($user['numero']); ?>">
                    <input type="hidden" name="colonia" value="<?php echo htmlspecialchars($user['colonia']); ?>">
                    <input type="hidden" name="cp"      value="<?php echo htmlspecialchars($user['cp']); ?>">
                    <input type="hidden" name="ciudad"  value="<?php echo htmlspecialchars($user['ciudad']); ?>">
                    <input type="hidden" name="estado"  value="<?php echo htmlspecialchars($user['estado']); ?>">
                    <input type="hidden" name="pais"    value="<?php echo htmlspecialchars($user['pais']); ?>">
                    <button type="submit" class="btn">Guardar cambios</button>
                </form>
            </div>

            <!-- Dirección de envío -->
            <div class="tab oculto" id="tab-direccion">
                <h3>Dirección de envío</h3>
                <form action="./db/updateCuenta.php" method="POST">
                    <!-- campos info ocultos para no perder datos -->
                    <input type="hidden" name="nombre"    value="<?php echo htmlspecialchars($user['nombre']); ?>">
                    <input type="hidden" name="apellidos" value="<?php echo htmlspecialchars($user['apellidos']); ?>">
                    <input type="hidden" name="email"     value="<?php echo htmlspecialchars($user['email']); ?>">

                    <div class="campo">
                        <label>Calle</label>
                        <input type="text" name="calle"
                               value="<?php echo htmlspecialchars($user['calle']); ?>"
                               placeholder="Ej. Av. Insurgentes">
                    </div>
                    <div class="campos-dobles">
                        <div class="campo">
                            <label>Número</label>
                            <input type="text" name="numero"
                                   value="<?php echo htmlspecialchars($user['numero']); ?>"
                                   placeholder="Ej. 123">
                        </div>
                        <div class="campo">
                            <label>Código postal</label>
                            <input type="text" name="cp"
                                   value="<?php echo htmlspecialchars($user['cp']); ?>"
                                   placeholder="Ej. 78000">
                        </div>
                    </div>
                    <div class="campo">
                        <label>Colonia</label>
                        <input type="text" name="colonia"
                               value="<?php echo htmlspecialchars($user['colonia']); ?>"
                               placeholder="Ej. Centro">
                    </div>
                    <div class="campos-dobles">
                        <div class="campo">
                            <label>Ciudad</label>
                            <input type="text" name="ciudad"
                                   value="<?php echo htmlspecialchars($user['ciudad']); ?>"
                                   placeholder="Ej. San Luis Potosí">
                        </div>
                        <div class="campo">
                            <label>Estado</label>
                            <input type="text" name="estado"
                                   value="<?php echo htmlspecialchars($user['estado']); ?>"
                                   placeholder="Ej. SLP">
                        </div>
                    </div>
                    <div class="campo">
                        <label>País</label>
                        <input type="text" name="pais"
                               value="<?php echo htmlspecialchars($user['pais'] ?: 'México'); ?>"
                               placeholder="México">
                    </div>
                    <button type="submit" class="btn">Guardar dirección</button>
                </form>
            </div>

        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop — José Orlando Juarez Ramírez | UASLP</p>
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
