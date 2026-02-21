<?php
// Iniciamos la sesión para poder destruirla
session_start();

// Borramos todas las variables de sesión
session_destroy();

// Redirigimos al login
header("Location: login.php");
exit();
?>
