
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sesión - POKE-WIKI</title>
<link rel="stylesheet" href="css/sesion.css">
</head>
<body>

<h2>Iniciar Sesión</h2>

<form action="validar_sesion.php" method="POST">
    <label>Correo:</label>
    <input type="email" name="correo" required>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <button type="submit">Ingresar</button>
</form>

<?php
if (isset($_GET["error"])) {
    echo "<p style='color:red;'>Correo o contraseña incorrectos</p>";
}
?>

</body>
</html>