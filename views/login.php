<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - Case Store</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 min-h-screen flex items-center justify-center p-4 antialiased font-sans">

    <div class="w-full max-w-md bg-slate-900/40 backdrop-blur-xl border border-slate-800 p-8 rounded-3xl shadow-2xl relative overflow-hidden">
        
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-500/10 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl"></div>

        <div class="text-center mb-8 relative">
            <div class="inline-flex p-3 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl text-white font-bold text-2xl shadow-lg shadow-emerald-500/20 mb-4">
                📦
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-white">¡Bienvenido de nuevo!</h1>
            <p class="text-sm text-slate-400 mt-1">Ingresa tus credenciales para acceder</p>
        </div>

        <form action="" method="POST" class="space-y-5 relative">
            
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2" for="usuario">Usuario</label>
                <div class="relative">
                    <span class="absolute inset-y-0 start-0 flex items-center ps-3.5 text-slate-500 text-sm">👤</span>
                    <input type="text" id="usuario" name="usuario" required
                           class="w-full ps-10 pe-4 py-3 bg-slate-950/60 border border-slate-800 rounded-xl text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500 transition-all duration-300"
                           placeholder="Ej: admin o vendedor1">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2" for="password">Contraseña</label>
                <div class="relative">
                    <span class="absolute inset-y-0 start-0 flex items-center ps-3.5 text-slate-500 text-sm">🔒</span>
                    <input type="password" id="password" name="password" required
                           class="w-full ps-10 pe-4 py-3 bg-slate-950/60 border border-slate-800 rounded-xl text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500 transition-all duration-300"
                           placeholder="••••••••">
                </div>
            </div>

            <button type="submit" 
                    class="w-full py-3 px-4 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-medium text-sm rounded-xl shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/30 transition-all duration-300 transform active:scale-[0.98] mt-2 cursor-pointer">
                Iniciar Sesión
            </button>

        </form>

        <div class="text-center mt-6 pt-6 border-t border-slate-800/60">
            <p class="text-xs text-slate-500">Case Store POS v1.0 &copy; 2026</p>
        </div>

    </div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php if (isset($error_login)): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: '¡Upps!',
                text: '<?php echo $error_login; ?>',
                background: '#0f172a', /* Fondo oscuro elegante */
                color: '#fff',
                confirmButtonColor: '#10b981' /* Botón verde */
            });
        </script>
    <?php endif; ?>
</body>
</html>
</body>
</html>