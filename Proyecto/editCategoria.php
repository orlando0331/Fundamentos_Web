<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php"); exit;
}
require "./db/db.php";

if (!isset($_GET["id"])) {
    header("Location: categorias.php"); exit;
}

$id     = (int)$_GET["id"];
$result = mysqli_query($conn, "SELECT * FROM categorias WHERE id=$id");
$cat    = mysqli_fetch_assoc($result);

if (!$cat) {
    header("Location: categorias.php?error=Categoria no encontrada"); exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Editar Categoria</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">TecnoShop</a>
    <ul>
        <li><a href="admin.php">PANEL ADMIN</a></li>
        <li><a href="categorias.php">CATEGORIAS</a></li>
        <li><a href="./db/logout.php">CERRAR SESION</a></li>
    </ul>
</nav>

<section class="cuenta-section">
    <h2>Editar Categoria</h2>
    <div style="max-width:500px;margin:0 auto;">
        <div class="cuenta-panel">
            <h3>Editando: <?php echo htmlspecialchars($cat['nombre']); ?></h3>
            <form action="./db/updateCategoria.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $cat['id']; ?>">
                <div class="campo">
                    <label>Nombre</label>
                    <input type="text" name="nombre"
                           value="<?php echo htmlspecialchars($cat['nombre']); ?>" required>
                </div>
                <div class="campo">
                    <label>Descripcion</label>
                    <textarea name="descripcion" rows="2"><?php echo htmlspecialchars($cat['descripcion']); ?></textarea>
                </div>
                <div style="display:flex;gap:12px;">
                    <button type="submit" class="btn">Guardar</button>
                    <button type="button" onclick="window.location.href='categorias.php'"
                            class="btn btn-gris">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop - Jose Orlando Juarez Ramirez | UASLP</p>
</footer>

</body>
</html>
