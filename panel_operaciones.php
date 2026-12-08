<?php

session_start();

if (
    !isset($_SESSION["id_usuario"]) ||
    $_SESSION["rol"] !== "operaciones"
) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de operaciones MIVERJY</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="login-container">

    <h1 style="color:#12845c;">MIVERJY</h1>

    <h2>Panel de operaciones</h2>

    <p>
        Bienvenido,
        <?php echo htmlspecialchars($_SESSION["nombre"]); ?>
    </p>

    <p>Desde aquí podrás gestionar los movimientos de los paquetes.</p>

    <br>

    <a href="cerrar_sesion.php">Cerrar sesión</a>

</div>

</body>
</html>