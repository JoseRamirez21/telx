<!DOCTYPE html>
<html lang="es" class="h-full bg-[#f8fafc]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CASE STORE - Sistema de Ventas</title>
    
    <!-- 🎨 Carga de Tailwind CSS para todo el diseño profesional -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Evitar fuentes genéricas -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="h-full text-slate-600 antialiased overflow-hidden">

    <!-- 🔄 CONTENEDOR MAESTRO -->
    <div class="min-h-screen flex">

        <!-- 1. INCLUSIÓN DEL SIDEBAR LATERAL (Fijo a la izquierda) -->
        <?php include "views/modules/sidebar.php"; ?>

        <!-- 2. CONTENEDOR DERECHO (El contenido que cambia dinámicamente) -->
        <!-- Nota el 'sm:ml-72': Deja el espacio exacto para que el sidebar no tape tus tablas -->
        <div class="flex-1 min-w-0 flex flex-col sm:ml-72 h-screen overflow-hidden">
            
            <!-- 📱 BARRA SUPERIOR MÓVIL (Solo se mira en celulares para abrir el menú) -->
            <header class="sm:hidden bg-[#0f172a] text-white px-4 py-3 flex items-center justify-between border-b border-[#334155]">
                <div class="flex items-center gap-2">
                    <span class="text-lg">📦</span>
                    <span class="font-bold text-xs tracking-wider font-mono">CASE STORE</span>
                </div>
                <!-- Botón para abrir menú en celular (puedes agregarle JS luego) -->
                <button type="button" onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')" class="p-1 text-slate-400 hover:text-white">
                    ☰
                </button>
            </header>

            <!-- 💻 ÁREA DE TRABAJO PRINCIPAL (Aquí se cargan tus páginas) -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-[#f1f5f9]">
                
                <?php
                // Enrutador dinámico de tu sistema MVC
                if (isset($_GET["url"])) {
                    if (
                        $_GET["url"] == "ventas" ||
                        $_GET["url"] == "productos" ||
                        $_GET["url"] == "dashboard" ||
                        $_GET["url"] == "configuracion" ||
                        $_GET["url"] == "logout"
                    ) {
                        include "views/" . $_GET["url"] . ".php";
                    } else {
                        echo '<div class="bg-white p-6 rounded-2xl border border-slate-200 text-center font-bold text-slate-400">⚠️ Vista no encontrada</div>';
                    }
                } else {
                    // Vista por defecto al entrar
                    include "views/ventas.php";
                }
                ?>

            </main>

        </div>
    </div>

</body>
</html>