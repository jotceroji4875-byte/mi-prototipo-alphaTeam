<?php
session_start();

if (isset($_SESSION["id_usuario"])) {
    if ($_SESSION["rol"] === "administrador") {
        header("Location: panel_admin.php");
    } else {
        header("Location: panel_operaciones.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | MIVERJY</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="login-container">

    <div class="logo">
        <div class="logo-icon">M</div>
        <h1>MIVERJY</h1>
        <p>Sistema de gestión y seguimiento de paquetes</p>
    </div>

    <form action="validar_login.php" method="POST">

        <h2>Bienvenido</h2>
        <p class="subtitulo">Ingresa tus datos para continuar</p>

        <?php if (isset($_GET["error"])): ?>
            <div class="error">
                Usuario o contraseña incorrectos.
            </div>
        <?php endif; ?>

        <label>Nombre de usuario</label>
        <input
            type="text"
            name="usuario"
            placeholder="Ingresa tu usuario"
            required
            maxlength="50"
            autocomplete="username"
        >

        <label>Contraseña</label>
        <input
            type="password"
            name="password"
            placeholder="Ingresa tu contraseña"
            required
            autocomplete="current-password"
        >

        <button type="submit">INICIAR SESIÓN</button>

    </form>

    <footer>
        © 2026 MIVERJY | Todos los derechos reservados
    </footer>

</div>

</body>
</html>