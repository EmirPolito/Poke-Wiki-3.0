<?php
// conexión básica MySQL
$conn = new mysqli("localhost", "root", "1234", "login");

if ($conn->connect_error) {
    die("Error de conexión");
}
?>
