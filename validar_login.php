<?php
session_start();

require_once "config/conexion.php";

// Verificar que el formulario haya sido enviado
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit();
}

// Recibir datos del formulario
$usuario = trim($_POST["usuario"] ?? "");
$password = $_POST["password"] ?? "";

if ($usuario === "" || $password === "") {
    header("Location: login.php?error=1");
    exit();
}

// Buscar usuario en MySQL
$sql = "SELECT * FROM usuarios WHERE usuario = ? LIMIT 1";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar consulta: " . $conexion->error);
}

$stmt->bind_param("s", $usuario);
$stmt->execute();

$resultado = $stmt->get_result();
$datos = $resultado->fetch_assoc();

// Comprobar usuario y contraseña
if (
    $datos &&
    password_verify($password, $datos["password"]) &&
    $datos["estado"] === "activo"
) {

    session_regenerate_id(true);

    $_SESSION["id_usuario"] = $datos["id_usuario"];
    $_SESSION["nombre"] = $datos["nombre"];
    $_SESSION["usuario"] = $datos["usuario"];
    $_SESSION["rol"] = $datos["rol"];

    if ($datos["rol"] === "administrador") {
        header("Location: panel_admin.php");
    } elseif ($datos["rol"] === "operaciones") {
        header("Location: panel_operaciones.php");
    } else {
        session_destroy();
        header("Location: login.php?error=1");
    }

    exit();

} else {
    header("Location: login.php?error=1");
    exit();
}

$stmt->close();
?>