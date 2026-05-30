<?php
$host   = "127.0.0.1";
$user   = "root";
$pass   = "";
$dbname = "tecnoshop";

$conn = mysqli_connect($host, $user, $pass, $dbname, 3306);
if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>
