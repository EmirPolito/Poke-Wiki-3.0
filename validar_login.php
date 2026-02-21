<?php
session_start();
include "conexion.php";

// Recibimos los datos del formulario
$usuario  = $_POST["usuario"];
$password = $_POST["password"];

// ============================================================
// CONSULTA SQL: buscamos el usuario en la tabla usuarios
// Hacemos JOIN con personas y roles para obtener nombre y rol
// ============================================================
$sql = "SELECT u.password, p.nombre, r.nombre_rol
        FROM usuarios u
        INNER JOIN personas p ON u.id_persona = p.id_persona
        INNER JOIN roles r ON u.id_rol = r.id_rol
        WHERE u.usuario = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

// Verificamos si encontró al usuario
if ($resultado->num_rows === 1) {

    $fila = $resultado->fetch_assoc();

    // Comparamos contraseña directa (sin encriptación, texto plano)
    if ($password == $fila["password"]) {

        // ============================================================
        // VARIABLES DE SESIÓN: guardamos los datos del usuario
        // ============================================================
        $_SESSION["usuario"] = $usuario;
        $_SESSION["nombre"]  = $fila["nombre"];
        $_SESSION["rol"]     = $fila["nombre_rol"];

        // Redirigimos a la portada principal
        header("Location: portada.php");
        exit();
    }
}

// Si no coincide → regresamos al login con error
header("Location: login.php?error=1");
exit();
?>
