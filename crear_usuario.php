<?php
require_once "config/conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $usuario = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";
    $rol = $_POST["rol"] ?? "";

    if (
        $nombre === "" ||
        $usuario === "" ||
        strlen($password) < 10 ||
        !in_array($rol, ["administrador", "operaciones"], true)
    ) {
        $mensaje = "Revisa los datos. La contraseña debe tener al menos 10 caracteres.";
    } else {

        $verificar = $conexion->prepare(
            "SELECT id_usuario FROM usuarios WHERE usuario = ?"
        );

        $verificar->bind_param("s", $usuario);
        $verificar->execute();

        if ($verificar->get_result()->num_rows > 0) {
            $mensaje = "Ese nombre de usuario ya existe.";
        } else {

            $correo = $usuario . "@miverjy.local";
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conexion->prepare(
                "INSERT INTO usuarios
                (nombre, usuario, correo, password, rol, estado)
                VALUES (?, ?, ?, ?, ?, 'activo')"
            );

            $stmt->bind_param(
                "sssss",
                $nombre,
                $usuario,
                $correo,
                $hash,
                $rol
            );

            if ($stmt->execute()) {
                $mensaje = "Usuario creado correctamente.";
            } else {
                $mensaje = "No se pudo crear el usuario.";
            }

            $stmt->close();
        }

        $verificar->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear usuario MIVERJY</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="login-container">

    <h1 style="color:#12845c;">MIVERJY</h1>
    <h2>Crear usuario</h2>

    <?php if ($mensaje !== ""): ?>
        <p><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nombre completo</label>
        <input type="text" name="nombre" required maxlength="100">

        <label>Nombre de usuario</label>
        <input type="text" name="usuario" required maxlength="50">

        <label>Contraseña</label>
        <input type="password" name="password" required minlength="10">

        <label>Tipo de usuario</label>
        <select name="rol" required>
            <option value="administrador">Administrador</option>
            <option value="operaciones">Operaciones</option>
        </select>

        <button type="submit">CREAR USUARIO</button>

    </form>

</div>

</body>
</html>