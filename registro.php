<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro - POKE-WIKI</title>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>

<div class="contenedor">

    <!-- LADO IZQUIERDO - descripción del sitio -->
    <div class="lado-izquierdo">
        <span class="marca"></span>
        <div class="linea"></div>

    </div>

    <!-- LADO DERECHO - formulario -->
    <div class="lado-derecho">
        <div class="caja">
            <h2>REGISTRO</h2>

            <form id="formAlumno">

                <label>Nombre:</label>
                <input type="text" id="nombre" name="nombre">

                <label>Correo:</label>
                <input type="email" id="correo" name="correo">

                <label>Usuario:</label>
                <input type="text" id="usuario" name="usuario">

                <label>Contraseña:</label>
                <input type="password" id="password" name="password">

                <label>Confirmar Contraseña:</label>
                <input type="password" id="confirmar" name="confirmar">

                <button type="submit">Registrarse</button>

                <a href="login.php" class="btn-texto">Iniciar sesión</a>

            </form>

            <div id="resultado"></div>
        </div>
    </div>

</div>

    <script>
        const form = document.getElementById("formAlumno");
        const salida = document.getElementById("resultado");

        form.addEventListener("submit", async e => {
            e.preventDefault();

            const nombre   = document.getElementById("nombre").value.trim();
            const correo   = document.getElementById("correo").value.trim();
            const usuario  = document.getElementById("usuario").value.trim();
            const password = document.getElementById("password").value;
            const confirmar = document.getElementById("confirmar").value;

            if (!nombre || !correo || !usuario || !password || !confirmar) {
                error("Completa todos los campos");
                return;
            }

            if (!correo.includes("@") || !correo.includes(".")) {
                error("Correo no válido");
                return;
            }

            if (password.length < 4) {
                error("La contraseña debe tener mínimo 4 caracteres");
                return;
            }

            if (password !== confirmar) {
                error("Las contraseñas no coinciden");
                return;
            }

            try {
                const res = await fetch("guardar.php", {
                    method: "POST",
                    body: new FormData(form)
                });

                const txt = await res.text();
                exito(txt);
                form.reset();

            } catch {
                error("Error de conexión");
            }
        });

        function error(msg) {
            salida.textContent = msg;
            salida.className = "rojo";
        }

        function exito(msg) {
            salida.textContent = msg;
            salida.className = "verde";
        }
    </script>

</body>
</html>