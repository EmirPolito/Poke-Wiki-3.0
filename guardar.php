<?php
include "conexion.php";

// Recibimos los datos del formulario
$nombre   = $_POST["nombre"];
$correo   = $_POST["correo"];
$usuario  = $_POST["usuario"];
$password = $_POST["password"];

// -------------------------------------------------------
// PASO 1: Insertar en la tabla personas (nombre y correo)
// -------------------------------------------------------
$sql1 = "INSERT INTO personas (nombre, correo) VALUES (?, ?)";
$stmt1 = $conn->prepare($sql1);
$stmt1->bind_param("ss", $nombre, $correo);

if (!$stmt1->execute()) {
    echo "Error al guardar persona";
    exit();
}

// Obtenemos el id de la persona recién insertada
$id_persona = $conn->insert_id;

// -------------------------------------------------------
// PASO 2: Insertar en la tabla usuarios
// Rol por defecto: 3 (Visitante)
// -------------------------------------------------------
$id_rol = 3;

$sql2 = "INSERT INTO usuarios (usuario, password, id_persona, id_rol) VALUES (?, ?, ?, ?)";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("ssii", $usuario, $password, $id_persona, $id_rol);

if ($stmt2->execute()) {
    echo "Usuario registrado correctamente";
} else {
    echo "Error al guardar usuario";
}

$conn->close();
?>