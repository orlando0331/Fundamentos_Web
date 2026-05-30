<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tecnoShop - Registro</title>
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
    <div class="login-box registro-box">
        <div class="login-img">
            <img src="imagenes/audifonos_air.jpg" alt="TecnoShop">
        </div>
        <div class="login-form">
            <h2>Crear cuenta</h2>

            <?php if (isset($_GET['error'])): ?>
                <p class="error-msg"><?php echo htmlspecialchars($_GET['error']); ?></p>
            <?php endif; ?>

            <form action="./db/registro.php" method="POST">
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required>
                </div>
                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="ejemplo@correo.com" required>
                </div>
                <div class="campo">
                    <label for="password">Contraseña <span class="hint">(mínimo 8 caracteres)</span></label>
                    <input type="password" id="password" name="password" minlength="8" placeholder="••••••••" required>
                </div>
                <div class="campo">
                    <label for="confirmar">Confirmar contraseña</label>
                    <input type="password" id="confirmar" name="confirmar" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn">Crear cuenta</button>
            </form>

            <p class="registro">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 tecnoShop — José Orlando Juarez Ramírez | UASLP</p>
</footer>

</body>
</html>
