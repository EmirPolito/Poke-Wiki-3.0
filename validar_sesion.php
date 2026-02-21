<?php
session_start();
include "conexion.php";

$correo = $_POST["correo"];
$password = $_POST["password"];

$sql = "SELECT * FROM alumnos WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();

    if (password_verify($password, $usuario["password"])) {
        $_SESSION["usuario"] = $usuario["nombre"];
        header("Location: inicio.php");
        exit();
    }
}

header("Location: sesion.php?error=1");
exit();
?>