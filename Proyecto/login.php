<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Iniciar Sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
    <a href="index.php" class="logo">TecnoShop</a>
    <ul>
        <li><a href="login.php">INICIA SESIÓN</a></li>
        <li><a href="index.php">PRODUCTOS</a></li>
        <li><a href="info.php">INFORMACION EXTRA</a></li>
    </ul>
</nav>

<section class="login">
    <div class="login-box">
        <div class="login-img">
            <img src="imagenes/audifonos_air.jpg" alt="TecnoShop">
        </div>
        <div class="login-form">
            <h2>Inicio de sesión</h2>

            <?php if (isset($_GET['error'])): ?>
                <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>
            <?php if (isset($_GET['mensaje'])): ?>
                <p style="color:#27ae60;font-size:13px;margin-bottom:12px;"><?php echo htmlspecialchars($_GET['mensaje']); ?></p>
            <?php endif; ?>

            <form action="./db/login.php" method="POST">
                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required>
                </div>
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn">Iniciar Sesión</button>
            </form>

            <p class="registro">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop — José Orlando Juarez Ramírez | UASLP</p>
</footer>

</body>
</html>
