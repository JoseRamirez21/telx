<!-- views/modules/sidebar.php -->
<!-- DISEÑO RESPONSIVO: Oculto en móviles (-translate-x-full), visible desde tablets/PC (sm:translate-x-0) -->
<aside id="sidebar" class="fixed top-0 left-0 z-40 w-72 h-screen transition-transform duration-300 -translate-x-full sm:translate-x-0 bg-[#0f172a] text-[#94a3b8] flex flex-col justify-between border-r border-[#475569] shadow-[6px_0_30px_rgba(0,0,0,0.3)] font-sans select-none">
    
    <!-- CONTENEDOR PRINCIPAL -->
    <div class="flex-1 flex flex-col pt-6 overflow-y-auto custom-scrollbar">
        
        <!-- 🏢 CABEZAL: ESPACIO PARA TU LOGO (MÁS GRANDE Y VISIBLE) -->
        <div class="px-6 mb-8">
            <div class="flex items-center gap-3.5">
                <!-- Contenedor del Logo con mejor proporción -->
                <div class="w-12 h-12 bg-[#1e293b] border border-[#475569] rounded-xl flex items-center justify-center overflow-hidden shadow-sm flex-shrink-0">
                    <!-- Cuando tengas tu logo listo, descomenta la línea de abajo y borra el emoji -->
                    <!-- <img src="assets/img/tu-logo.png" alt="Logo" class="w-full h-full object-cover"> -->
                    <span class="text-xl">📦</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <!-- Letras de la marca más grandes -->
                    <span class="text-sm font-bold text-white tracking-wider uppercase font-mono truncate">
                        CASE STORE
                    </span>
                    <div class="flex items-center gap-1.5 mt-1">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
                        <span class="text-[10px] text-slate-400 font-semibold tracking-wider uppercase font-mono">
                            Online
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 🔍 ENTRADA DE CONTROL / BUSCADOR -->
        <div class="px-5 mb-6">
            <form action="index.php?url=busqueda-global" method="POST" class="m-0 p-0 relative">
                <input type="text" name="buscar_global" autofocus autocomplete="off"
                       class="w-full pl-4 pr-10 py-2.5 bg-[#020617]/50 border border-[#334155] rounded-xl text-sm text-slate-200 placeholder-[#475569] focus:outline-none focus:border-[#64748b] transition-colors" 
                       placeholder="Escanear o buscar...">
                <span class="absolute right-3.5 top-3 text-xs text-[#475569] font-mono pointer-events-none">↵</span>
            </form>
        </div>

        <!-- 🛠️ SECCIONES DE NAVEGACIÓN CON TEXTOS AMPLIADOS -->
        <div class="flex-1 space-y-6">
            <?php $current_url = $_GET['url'] ?? 'dashboard'; ?>

            <!-- GRUPO OPERACIONES -->
            <div>
                <!-- Título de grupo más legible -->
                <span class="px-6 text-[10px] font-bold text-[#64748b] uppercase tracking-widest block mb-2.5 font-mono">Operaciones</span>
                <nav class="space-y-1">
                    <!-- Subimos el tamaño a 'text-sm' para máxima claridad al dar clic -->
                    <a href="index.php?url=ventas" 
                       class="flex items-center justify-between px-6 py-3 text-sm font-medium transition-colors no-underline relative group <?php echo $current_url === 'ventas' ? 'text-white bg-[#1e293b]/80 font-bold' : 'text-slate-400 hover:text-white hover:bg-[#1e293b]/30' ;?>">
                        <div class="flex items-center gap-3">
                            <span class="text-base opacity-90">🛒</span> Ventas de Mostrador
                        </div>
                        <?php if($current_url === 'ventas'): ?>
                            <div class="absolute left-0 w-1.5 h-full bg-emerald-500"></div>
                        <?php endif; ?>
                    </a>
                </nav>
            </div>

            <!-- GRUPO ADMINISTRACIÓN (Solo Admin) -->
            <?php if(($_SESSION['rol'] ?? '') === 'Administrador'): ?>
            <div>
                <span class="px-6 text-[10px] font-bold text-[#64748b] uppercase tracking-widest block mb-2.5 font-mono">Administración</span>
                <nav class="space-y-1 font-medium">
                    
                    <!-- Dashboard -->
                    <a href="index.php?url=dashboard" 
                       class="flex items-center px-6 py-3 text-sm transition-colors no-underline relative <?php echo $current_url === 'dashboard' ? 'text-white bg-[#1e293b]/80 font-bold' : 'text-slate-400 hover:text-white hover:bg-[#1e293b]/30' ;?>">
                        <span class="mr-3 text-base opacity-90">📊</span> Panel de Reportes
                        <?php if($current_url === 'dashboard'): ?>
                            <div class="absolute left-0 w-1.5 h-full bg-emerald-500"></div>
                        <?php endif; ?>
                    </a>

                    <!-- Inventario -->
                    <a href="index.php?url=productos" 
                       class="flex items-center px-6 py-3 text-sm transition-colors no-underline relative <?php echo $current_url === 'productos' ? 'text-white bg-[#1e293b]/80 font-bold' : 'text-slate-400 hover:text-white hover:bg-[#1e293b]/30' ;?>">
                        <span class="mr-3 text-base opacity-90">📦</span> Control de Inventario
                        <?php if($current_url === 'productos'): ?>
                            <div class="absolute left-0 w-1.5 h-full bg-emerald-500"></div>
                        <?php endif; ?>
                    </a>

                    <!-- Configuración -->
                    <a href="index.php?url=configuracion" 
                       class="flex items-center px-6 py-3 text-sm transition-colors no-underline relative <?php echo $current_url === 'configuracion' ? 'text-white bg-[#1e293b]/80 font-bold' : 'text-slate-400 hover:text-white hover:bg-[#1e293b]/30' ;?>">
                        <span class="mr-3 text-base opacity-90">⚙️</span> Marcas y Gamas
                        <?php if($current_url === 'configuracion'): ?>
                            <div class="absolute left-0 w-1.5 h-full bg-emerald-500"></div>
                        <?php endif; ?>
                    </a>

                </nav>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- PIE DE PÁGINA: CUENTA ACTIVA -->
    <div class="p-5 bg-[#0b0f19]/60 border-t border-[#334155]">
        <div class="flex items-center justify-between px-1 mb-4">
            <div class="flex flex-col min-w-0">
                <!-- Nombre de usuario más grande y nítido -->
                <span class="text-sm font-bold text-slate-100 truncate leading-tight"><?php echo $_SESSION['nombre'] ?? 'Usuario'; ?></span>
                <span class="text-[10px] text-slate-400 font-mono tracking-wider uppercase mt-1"><?php echo $_SESSION['rol'] ?? 'Personal'; ?></span>
            </div>
            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.6)] flex-shrink-0"></div>
        </div>
        <a href="index.php?url=logout" 
           class="w-full flex items-center justify-center py-2.5 bg-[#0f172a] hover:bg-rose-950/20 border border-[#334155] hover:border-rose-900/50 text-sm font-semibold text-slate-400 hover:text-rose-400 rounded-xl transition-colors no-underline">
            Cerrar Sesión
        </a>
    </div>
</aside>

<!-- RESET GENERAL -->
<style>
    #sidebar a, #sidebar a:hover, #sidebar a:focus, #sidebar a:active {
        text-decoration: none !important;
        outline: none !important;
    }
    .custom-scrollbar::-webkit-scrollbar { width: 3px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 2px; }
</style>