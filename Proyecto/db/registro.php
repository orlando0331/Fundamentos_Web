<?php
require "db.php";

$nombre   = $_POST["nombre"]    ?? '';
$email    = $_POST["email"]     ?? '';
$password = $_POST["password"]  ?? '';
$confirmar = $_POST["confirmar"] ?? '';

if (!$nombre || !$email || !$password) {
    header("Location: ../registro.php?error=Todos los campos son obligatorios");
    return;
}
if (strlen($password) < 8) {
    header("Location: ../registro.php?error=La contraseña debe tener al menos 8 caracteres");
    return;
}
if ($password !== $confirmar) {
    header("Location: ../registro.php?error=Las contraseñas no coinciden");
    return;
}

$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    header("Location: ../registro.php?error=El correo ya está registrado");
    return;
}

$sql = "INSERT INTO users (nombre, apellidos, email, password, role)
        VALUES ('$nombre', '', '$email', '$password', 'cliente')";

if (mysqli_query($conn, $sql)) {
    header("Location: ../login.php?mensaje=Cuenta creada. Ahora inicia sesión");
} else {
    header("Location: ../registro.php?error=Error al registrar usuario");
}
?>
