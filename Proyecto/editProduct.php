<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
require "./db/db.php";

if (!isset($_GET["id"])) {
    header("Location: admin.php?error=ID invalido");
    exit;
}

$id     = (int)$_GET["id"];
$sql    = "SELECT * FROM productos WHERE id=$id";
$result = mysqli_query($conn, $sql);
$p      = mysqli_fetch_assoc($result);

if (!$p) {
    header("Location: admin.php?error=Producto no encontrado");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Editar Producto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">TecnoShop</a>
    <ul>
        <li><a href="admin.php">PANEL ADMIN</a></li>
        <li><a href="index.php#productos">PRODUCTOS</a></li>
        <li><a href="./db/logout.php">CERRAR SESI&Oacute;N</a></li>
    </ul>
</nav>

<section class="cuenta-section">
    <h2>Editar producto</h2>

    <?php if (isset($_GET['error'])): ?>
        <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <div style="max-width:600px;margin:0 auto;">
        <div class="cuenta-panel">
            <h3>Editando: <?php echo htmlspecialchars($p['nombre']); ?></h3>

            <form action="./db/updateProduct.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

                <div class="campo">
                    <label>Nombre</label>
                    <input type="text" name="nombre"
                           value="<?php echo htmlspecialchars($p['nombre']); ?>" required>
                </div>
                <div class="campos-dobles">
                    <div class="campo">
                        <label>Precio (MXN)</label>
                        <input type="number" name="precio"
                               value="<?php echo $p['precio']; ?>" min="1" required>
                    </div>
                    <div class="campo">
                        <label>Categor&iacute;a</label>
                        <select name="categoria">
                            <?php
                            $cats = ['Audifonos','Smartwatch','Cargadores','Laptops','Telefonos','Drones','Otros'];
                            foreach ($cats as $cat):
                            ?>
                                <option <?php echo $p['categoria'] == $cat ? 'selected' : ''; ?>>
                                    <?php echo $cat; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="campos-dobles">
                    <div class="campo">
                        <label>Color</label>
                        <input type="text" name="color"
                               value="<?php echo htmlspecialchars($p['color']); ?>">
                    </div>
                    <div class="campo">
                        <label>Disponibilidad</label>
                        <select name="disponibilidad">
                            <option value="disponible" <?php echo $p['disponibilidad']=='disponible'?'selected':''; ?>>En stock</option>
                            <option value="agotado"    <?php echo $p['disponibilidad']=='agotado'   ?'selected':''; ?>>Agotado</option>
                        </select>
                    </div>
                </div>
                <div class="campo">
                    <label>Nueva imagen (opcional)</label>
                    <input type="file" name="foto" accept="image/*">
                    <?php if ($p['foto']): ?>
                        <small style="color:#888;">Imagen actual: <?php echo htmlspecialchars($p['foto']); ?></small>
                    <?php endif; ?>
                </div>
                <div class="campo">
                    <label>Descripci&oacute;n</label>
                    <textarea name="descripcion" rows="3"><?php echo htmlspecialchars($p['descripcion']); ?></textarea>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;">
                    <button type="submit" class="btn">Guardar cambios</button>
                    <button type="button" onclick="window.location.href='admin.php'"
                            class="btn btn-gris">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop &mdash; Jos&eacute; Orlando Juarez Ram&iacute;rez | UASLP</p>
</footer>

</body>
</html>
