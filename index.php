<?php
// index.php (Enrutador Principal con Control de Acceso)

// 1. Requerir la conexión y el modelo de usuario de forma global
include_once __DIR__ . "/config/conexion.php";
include_once __DIR__ . "/models/Usuario.php";

// 2. Iniciar la sesión para rastrear al usuario
session_start();

// 🔥 LÓGICA PARA PROCESAR EL LOGIN
if (isset($_POST['usuario']) && isset($_POST['password'])) {
    $userInput = trim($_POST['usuario']);
    $passInput = trim($_POST['password']);

    $instanciaUsuario = new Usuario();
    $respuesta = $instanciaUsuario->login($userInput, $passInput);

    if (is_array($respuesta)) {
        // ¡Login Exitoso! Guardamos los datos en la sesión del navegador
        $_SESSION['usuario_id'] = $respuesta['id'];
        $_SESSION['nombre']     = $respuesta['nombre'];
        $_SESSION['usuario']    = $respuesta['usuario'];
        $_SESSION['rol']        = $respuesta['rol'];

        // Redirigimos a la pantalla principal limpia
        header("Location: index.php?url=dashboard");
        exit();
    } else {
        // Si hay error, creamos una variable temporal para avisarle a la vista
        $error_login = ($respuesta === "inactivo") 
            ? "El usuario se encuentra desactivado." 
            : "Usuario o contraseña incorrectos.";
    }
}

// 3. CAPTURA DE RUTA
$url = isset($_GET['url']) ? $_GET['url'] : 'dashboard';

// 4. VERIFICACIÓN DE LOGUEO (Seguridad)
if (!isset($_SESSION['usuario_id'])) {
    include_once "views/login.php";
    exit();
}



// 5. SI SÍ INICIÓ SESIÓN: Cargamos la estructura elegante del sistema
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Store - POS Premium</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased font-sans">

    <?php include_once "views/modules/sidebar.php"; ?>

    <main class="p-4 sm:ml-64 min-h-screen transition-all duration-300">
        
        <?php
        // SISTEMA DE RUTAS INTELIGENTE
        switch ($url) {
            case 'dashboard':
                // Si es vendedor, podríamos redirigirlo automáticamente a ventas desde el controlador
                include_once "views/dashboard.php";
                break;
                
            case 'ventas':
                include_once "views/ventas.php";
                break;
                
            case 'productos':
                // Protección extra: Si un vendedor intenta escribir la URL a mano, lo bloqueamos
                if ($_SESSION['rol'] !== 'Administrador') {
                    echo "<div class='p-6 bg-white rounded-2xl shadow-sm text-center text-rose-500 font-medium mt-10'>⚠️ No tienes permisos para acceder a esta sección.</div>";
                } else {
                    include_once "views/productos.php";
                }
                break;
                
            case 'configuracion':
                if ($_SESSION['rol'] !== 'Administrador') {
                    echo "<div class='p-6 bg-white rounded-2xl shadow-sm text-center text-rose-500 font-medium mt-10'>⚠️ No tienes permisos para acceder a esta sección.</div>";
                } else {
                    include_once "views/configuracion.php";
                }
                break;

            case 'logout':
                // Destruir la sesión y regresar al login
                session_destroy();
                header("Location: index.php");
                break;
                
            default:
                echo "<div class='p-6 bg-white rounded-2xl shadow-sm text-center text-rose-500 font-medium mt-10'>⚠️ La pantalla que buscas no existe.</div>";
                break;
        }
        ?>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>