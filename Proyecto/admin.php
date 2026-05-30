<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?error=Acceso denegado");
    exit;
}
require "./db/db.php";

$sql    = "SELECT * FROM productos";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Panel Admin</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">TecnoShop</a>
    <ul>
        <li><a href="index.php#productos">PRODUCTOS</a></li>
        <li><a href="categorias.php">CATEGORIAS</a></li>
        <li><a href="./db/logout.php">CERRAR SESION</a></li>
    </ul>
</nav>

<section class="admin-section">
    <h2>Panel de Administrador</h2>

    <?php if (isset($_GET['error'])): ?>
        <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <div class="admin-contenedor">

        <div class="cuenta-sidebar">
            <button class="sidebar-btn activo" onclick="mostrarTab('anadir', this)">&Ntilde;adir producto</button>
            <button class="sidebar-btn"        onclick="mostrarTab('lista',  this)">Editar / Eliminar</button>
        </div>

        <div class="cuenta-panel">

            <!-- Tab: Anadir -->
            <div class="tab" id="tab-anadir">
                <h3>A&ntilde;adir producto</h3>
                <form action="./db/insertProduct.php" method="POST" enctype="multipart/form-data">
                    <div class="campo">
                        <label>Nombre</label>
                        <input type="text" name="nombre" placeholder="Nombre del producto" required>
                    </div>
                    <div class="campos-dobles">
                        <div class="campo">
                            <label>Precio (MXN)</label>
                            <input type="number" name="precio" placeholder="Ej. 1200" min="1" required>
                        </div>
                        <div class="campo">
                            <label>Categor&iacute;a</label>
                            <select name="categoria" required>
                                <option value="">Selecciona</option>
                                <option>Audifonos</option>
                                <option>Smartwatch</option>
                                <option>Cargadores</option>
                                <option>Laptops</option>
                                <option>Telefonos</option>
                                <option>Drones</option>
                                <option>Otros</option>
                            </select>
                        </div>
                    </div>
                    <div class="campos-dobles">
                        <div class="campo">
                            <label>Color</label>
                            <input type="text" name="color" placeholder="Ej. Negro, Blanco">
                        </div>
                        <div class="campo">
                            <label>Disponibilidad</label>
                            <select name="disponibilidad">
                                <option value="disponible">En stock</option>
                                <option value="agotado">Agotado</option>
                            </select>
                        </div>
                    </div>
                    <div class="campo">
                        <label>Imagen</label>
                        <input type="file" name="foto" accept="image/*">
                    </div>
                    <div class="campo">
                        <label>Descripci&oacute;n</label>
                        <textarea name="descripcion" rows="3" placeholder="Descripcion del producto..."></textarea>
                    </div>
                    <button type="submit" class="btn">Guardar producto</button>
                </form>
            </div>

            <!-- Tab: Lista -->
            <div class="tab oculto" id="tab-lista">
                <h3>Administrar productos</h3>
                <div class="admin-lista">
                    <?php
                    $r2 = mysqli_query($conn, "SELECT * FROM productos");
                    while ($prod = mysqli_fetch_assoc($r2)):
                    ?>
                        <div class="admin-item">
                            <div class="admin-item-info">
                                <span class="admin-item-nombre"><?php echo htmlspecialchars($prod['nombre']); ?></span>
                                <span class="admin-item-cat">
                                    <?php echo htmlspecialchars($prod['categoria']); ?> &middot;
                                    $<?php echo number_format($prod['precio'], 0, '.', ','); ?> MXN
                                </span>
                            </div>
                            <div style="display:flex;gap:8px;">
                                <button onclick="window.location.href='editProduct.php?id=<?php echo $prod['id']; ?>'"
                                        class="btn admin-btn-edit">Editar</button>
                                <button onclick="if(confirm('Eliminar <?php echo htmlspecialchars($prod['nombre']); ?>?')) window.location.href='./db/deleteProduct.php?id=<?php echo $prod['id']; ?>'"
                                        class="btn btn-danger admin-btn-edit">Eliminar</button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop &mdash; Jos&eacute; Orlando Juarez Ram&iacute;rez | UASLP</p>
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
