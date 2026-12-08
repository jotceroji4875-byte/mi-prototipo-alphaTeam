<?php
session_start();

if (!isset($_SESSION["id_usuario"]) || $_SESSION["rol"] !== "administrador") {
    header("Location: login.php");
    exit();
}

require_once "config/conexion.php";

function contarRegistros($conexion, $tabla) {
    $permitidas = [
        "usuarios",
        "paquetes",
        "codigos_qr",
        "seguimiento",
        "entregas"
    ];

    if (!in_array($tabla, $permitidas, true)) {
        return 0;
    }

    $consulta = $conexion->query("SELECT COUNT(*) AS total FROM `$tabla`");

    if (!$consulta) {
        return 0;
    }

    return (int)$consulta->fetch_assoc()["total"];
}

$usuarios = contarRegistros($conexion, "usuarios");
$paquetes = contarRegistros($conexion, "paquetes");
$codigos = contarRegistros($conexion, "codigos_qr");
$entregas = contarRegistros($conexion, "entregas");

$nombre = htmlspecialchars($_SESSION["nombre"] ?? "Administrador");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MIVERJY | Panel administrativo</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f1f5f2;
    color: #24352b;
}

.contenedor {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 245px;
    background: #124b35;
    color: white;
    padding: 28px 18px;
    flex-shrink: 0;
}

.logo {
    font-size: 27px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 8px;
}

.sublogo {
    text-align: center;
    font-size: 11px;
    color: #c6e3d3;
    margin-bottom: 38px;
    letter-spacing: 2px;
}

.sidebar h4 {
    color: #b9d8c7;
    font-size: 11px;
    margin: 20px 10px 12px;
}

.menu a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px 14px;
    border-radius: 9px;
    margin-bottom: 7px;
    transition: .2s;
    font-size: 14px;
}

.menu a:hover, .menu a.activo {
    background: #267b55;
}

.principal {
    flex: 1;
    min-width: 0;
}

.barra {
    background: white;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 8px #0000000b;
}

.barra h2 {
    font-size: 20px;
}

.barra span {
    color: #60816d;
    font-size: 13px;
}

.contenido {
    padding: 32px;
}

.bienvenida {
    background: linear-gradient(120deg, #176044, #2c9566);
    color: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 28px;
}

.bienvenida h1 {
    font-size: 27px;
    margin-bottom: 10px;
}

.bienvenida p {
    color: #e1f3e8;
    font-size: 14px;
}

.estadisticas {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 32px;
}

.tarjeta {
    background: white;
    border-radius: 13px;
    padding: 22px;
    box-shadow: 0 3px 12px #00000009;
    border: 1px solid #e5eee8;
}

.tarjeta .icono {
    font-size: 26px;
    margin-bottom: 13px;
}

.tarjeta h3 {
    font-size: 28px;
    color: #176044;
    margin-bottom: 6px;
}

.tarjeta p {
    font-size: 13px;
    color: #718078;
}

.seccion-titulo {
    margin: 28px 0 16px;
    font-size: 20px;
}

.modulos {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.modulo {
    background: white;
    border-radius: 13px;
    padding: 23px;
    border: 1px solid #e5eee8;
}

.modulo .icono {
    font-size: 29px;
    margin-bottom: 12px;
}

.modulo h3 {
    margin-bottom: 9px;
    font-size: 17px;
}

.modulo p {
    font-size: 13px;
    color: #718078;
    line-height: 1.6;
    margin-bottom: 17px;
}

.boton {
    display: inline-block;
    background: #176044;
    color: white;
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 7px;
    font-size: 13px;
}

.boton:hover {
    background: #267b55;
}

.pendiente {
    display: inline-block;
    color: #8b6b22;
    background: #fff4d8;
    padding: 7px 10px;
    border-radius: 6px;
    font-size: 11px;
}

.pie {
    padding: 25px 5px;
    text-align: center;
    color: #87958c;
    font-size: 12px;
}

@media(max-width: 950px) {
    .estadisticas {
        grid-template-columns: repeat(2, 1fr);
    }

    .modulos {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px) {
    .contenedor {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
    }

    .contenido {
        padding: 18px;
    }

    .modulos {
        grid-template-columns: 1fr;
    }

    .barra {
        padding: 16px;
    }
}
</style>
</head>

<body>

<div class="contenedor">

    <aside class="sidebar">

        <div class="logo">MIVERJY</div>
        <div class="sublogo">GESTIÓN DE PAQUETERÍA</div>

        <div class="menu">
            <h4>MENÚ PRINCIPAL</h4>

            <a href="panel_admin.php" class="activo">⌂ Inicio</a>

            <a href="crear_usuario.php">♙ Usuarios</a>

            <a href="panel_operaciones.php">▣ Operaciones</a>

            <h4>GESTIÓN DE ENVÍOS</h4>

            <a href="#paquetes">▤ Paquetes</a>

            <a href="#codigos">▦ Códigos QR</a>

            <a href="#seguimiento">⌖ Seguimiento</a>

            <a href="#reportes">▥ Reportes</a>

            <h4>CUENTA</h4>

            <a href="cerrar_session.php">↪ Cerrar sesión</a>
        </div>

    </aside>

    <main class="principal">

        <header class="barra">
            <h2>Panel administrativo</h2>
            <span>Administrador: <?php echo $nombre; ?></span>
        </header>

        <section class="contenido">

            <div class="bienvenida">
                <h1>¡Bienvenido a MIVERJY!</h1>
                <p>
                    Sistema de administración y seguimiento
                    inteligente de paquetes.
                </p>
            </div>

            <h2 class="seccion-titulo">Resumen general</h2>

            <div class="estadisticas">

                <div class="tarjeta">
                    <div class="icono">♙</div>
                    <h3><?php echo $usuarios; ?></h3>
                    <p>Usuarios registrados</p>
                </div>

                <div class="tarjeta">
                    <div class="icono">▣</div>
                    <h3><?php echo $paquetes; ?></h3>
                    <p>Paquetes registrados</p>
                </div>

                <div class="tarjeta">
                    <div class="icono">▦</div>
                    <h3><?php echo $codigos; ?></h3>
                    <p>Códigos QR registrados</p>
                </div>

                <div class="tarjeta">
                    <div class="icono">✓</div>
                    <h3><?php echo $entregas; ?></h3>
                    <p>Entregas registradas</p>
                </div>

            </div>

            <h2 class="seccion-titulo">Módulos del sistema</h2>

            <div class="modulos">

                <div class="modulo">
                    <div class="icono">♙</div>
                    <h3>Usuarios</h3>
                    <p>
                        Registra y administra las cuentas
                        de los trabajadores del sistema.
                    </p>
                    <a href="crear_usuario.php" class="boton">
                        Administrar usuarios
                    </a>
                </div>

                <div class="modulo" id="paquetes">
                    <div class="icono">▣</div>
                    <h3>Paquetes</h3>
                    <p>
                        Módulo para registrar y consultar
                        los paquetes de MIVERJY.
                    </p>
                    <span class="pendiente">En desarrollo</span>
                </div>

                <div class="modulo" id="codigos">
                    <div class="icono">▦</div>
                    <h3>Códigos QR</h3>
                    <p>
                        Módulo para generar y consultar
                        códigos QR de los paquetes.
                    </p>
                    <span class="pendiente">En desarrollo</span>
                </div>

                <div class="modulo" id="seguimiento">
                    <div class="icono">⌖</div>
                    <h3>Seguimiento</h3>
                    <p>
                        Consulta los movimientos y la
                        ubicación registrada de los envíos.
                    </p>
                    <span class="pendiente">En desarrollo</span>
                </div>

                <div class="modulo">
                    <div class="icono">▣</div>
                    <h3>Operaciones</h3>
                    <p>
                        Accede al panel de los trabajadores
                        encargados de los movimientos.
                    </p>
                    <a href="panel_operaciones.php" class="boton">
                        Ir a operaciones
                    </a>
                </div>

                <div class="modulo" id="reportes">
                    <div class="icono">▥</div>
                    <h3>Reportes</h3>
                    <p>
                        Espacio para consultar estadísticas
                        e informes de los envíos.
                    </p>
                    <span class="pendiente">En desarrollo</span>
                </div>

            </div>

            <div class="pie">
                MIVERJY © 2026 | Sistema de gestión de paquetería
            </div>

        </section>

    </main>

</div>

</body>
</html>