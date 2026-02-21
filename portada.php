<?php
// ============================================================
// PROTECCIÓN DE SESIÓN: si no hay sesión activa, al login
// ============================================================
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>POKE-WIKI</title>
    <link rel="stylesheet" href="css/encabezado-pie.css">
    <link rel="stylesheet" href="css/inicio.css">
</head>

<body>

<!-- HERO -->
<header class="hero">
    <div class="hero-texto">
        <h1>POKE-WIKI</h1>
        <!-- MOSTRAMOS nombre y rol del usuario en sesión -->
        <p>Bienvenido: <strong><?php echo $_SESSION["nombre"]; ?></strong> - <?php echo $_SESSION["rol"]; ?> 🔥</p>
    </div>
</header>

<!-- NAV -->
<nav class="menu">
    <a class="activo" href="#">Inicio</a>
    <a href="regiones-pokemon.php">Regiones</a>
    <a href="mapas-regiones.php">Mapas</a>
    <a href="pokemones-legendarios.php">Legendarios</a>
    <a href="pokemones-iniciales.php">Iniciales</a>
    <a href="mini-juegos.php">Mini Juegos</a>
    <a href="logout.php">Cerrar Sesión</a>
</nav>


<!-- SECCION 1 -->
<section class="bloque">
    
    <div class="bloque-texto">
        <h2>Explora las Regiones Pokémon</h2>
        <p>
            Cada región del mundo Pokémon tiene su propia cultura, criaturas y desafíos.
            Desde Kanto hasta Paldea, cada territorio ofrece aventuras únicas y gimnasios
            que pondrán a prueba tus habilidades como entrenador.
        </p>

        <a href="#" class="btn">Ver regiones</a>
    </div>

    <div class="bloque-img">
        <img src="https://img.anmosugoi.com/file/media-sugoi/2024/02/POKEMON-EN-3D-PORTADA.webp" alt="">
    </div>

</section>


<!-- SECCION 2 -->
<section class="bloque bloque-invertido">

    <div class="bloque-texto">
        <h2>Pokémon Legendarios</h2>
        <p>
            Los Pokémon legendarios son criaturas únicas con poderes extraordinarios.
            Muchos forman parte de historias antiguas y mitologías dentro del universo Pokémon.
        </p>

        <a href="#" class="btn">Descubrir legendarios</a>
    </div>

    <div class="bloque-img">
        <img src="https://img.anmosugoi.com/file/media-sugoi/2024/02/POKEMON-EN-3D-PORTADA.webp" alt="">
    </div>

</section>


<!-- BANNER -->
<section class="banner">
    <h2>¿Listo para convertirte en Maestro Pokémon?</h2>
    <p>Aprende estrategias, conoce criaturas y vive la aventura completa.</p>
    <a href="#" class="btn">Comenzar aventura</a>
</section>


<!-- FOOTER -->
<footer class="pie">
    <p>© 2026 POKE-WIKI | ¡Atrápalos ya!</p>
</footer>

</body>
</html>
