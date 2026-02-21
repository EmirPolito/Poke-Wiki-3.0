<?php
// Iniciamos sesión por si viene un mensaje de error
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - POKE-WIKI</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="contenedor">

    <!-- LADO IZQUIERDO - bienvenida -->
    <div class="lado-izquierdo">
        <span class="marca"></span>
        <div class="linea"></div>

    </div>

    <!-- LADO DERECHO - formulario -->
    <div class="lado-derecho">
        <div class="caja">

            <h2>INICIAR SESIÓN</h2>

            <!-- FORMULARIO: envía datos a validar_login.php por método POST -->
            <form action="validar_login.php" method="POST">

                <label>Usuario:</label>
                <input type="text" name="usuario" required>

                <label>Contraseña:</label>
                <input type="password" name="password" required>

                <button type="submit">Ingresar</button>

                <a href="registro.php" class="btn-texto">¿No tienes cuenta? Regístrate</a>

            </form>

            <!-- MOSTRAR MENSAJE DE ERROR si el login falló -->
            <?php
            if (isset($_GET["error"])) {
                echo "<p class='error'>Usuario o contraseña incorrectos</p>";
            }
            ?>

        </div>
    </div>

</div>

</body>
</html>
