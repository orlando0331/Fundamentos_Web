<?php
session_start();
require "db.php";

if (!isset($_POST["email"]) || !isset($_POST["password"])) {
    header("Location: ../login.php?error=Datos incompletos");
    return;
}

$email    = $_POST["email"];
$password = $_POST["password"];

$sql    = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$query  = mysqli_query($conn, $sql);
$result = mysqli_fetch_array($query);

if ($result) {
    $_SESSION['id']     = $result['id'];
    $_SESSION['nombre'] = $result['nombre'];
    $_SESSION['email']  = $result['email'];
    $_SESSION['role']   = $result['role'];

    if ($result['role'] == 'admin') {
        header("Location: ../admin.php");
    } else {
        header("Location: ../index.php");
    }
} else {
    header("Location: ../login.php?error=Correo o contraseña incorrectos");
}
?>
