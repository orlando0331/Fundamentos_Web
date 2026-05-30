<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php?error=Acceso denegado"); exit;
}
require "./db/db.php";

$result = mysqli_query($conn, "SELECT * FROM categorias ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Categorias</title>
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

<section class="admin-section">
    <h2>Gestion de Categorias</h2>

    <?php if (isset($_GET['error'])): ?>
        <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php endif; ?>

    <div class="admin-contenedor">

        <div class="cuenta-sidebar">
            <button class="sidebar-btn activo" onclick="mostrarTab('agregar', this)">Agregar categoria</button>
            <button class="sidebar-btn"        onclick="mostrarTab('lista',   this)">Ver categorias</button>
        </div>

        <div class="cuenta-panel">

            <!-- Tab: Agregar -->
            <div class="tab" id="tab-agregar">
                <h3>Agregar categoria</h3>
                <form action="./db/insertCategoria.php" method="POST">
                    <div class="campo">
                        <label>Nombre</label>
                        <input type="text" name="nombre" placeholder="Ej. Audifonos" required>
                    </div>
                    <div class="campo">
                        <label>Descripcion</label>
                        <textarea name="descripcion" rows="2" placeholder="Descripcion breve..."></textarea>
                    </div>
                    <button type="submit" class="btn">Guardar categoria</button>
                </form>
            </div>

            <!-- Tab: Lista -->
            <div class="tab oculto" id="tab-lista">
                <h3>Categorias registradas</h3>
                <div class="admin-lista">
                    <?php while ($cat = mysqli_fetch_assoc($result)): ?>
                        <div class="admin-item">
                            <div class="admin-item-info">
                                <span class="admin-item-nombre"><?php echo htmlspecialchars($cat['nombre']); ?></span>
                                <span class="admin-item-cat"><?php echo htmlspecialchars($cat['descripcion']); ?></span>
                            </div>
                            <div style="display:flex;gap:8px;">
                                <button onclick="window.location.href='editCategoria.php?id=<?php echo $cat['id']; ?>'"
                                        class="btn admin-btn-edit">Editar</button>
                                <button onclick="if(confirm('Eliminar categoria?')) window.location.href='./db/deleteCategoria.php?id=<?php echo $cat['id']; ?>'"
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
