<?php
include_once "controllers/ProductoController.php"; // Ajusta la ruta si es necesario
include_once "models/Producto.php";
?><!-- views/productos.php -->
<div class="space-y-6 font-sans antialiased pb-6">

    <!-- 📊 SECCIONES DE RESUMEN METRICAS (Tarjetas Limpias) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Total de Cases -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Total de Modelos</span>
                <span class="text-2xl font-black text-slate-800 mt-1 block">342</span>
            </div>
            <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-lg">📦</div>
        </div>
        <!-- Stock Crítico / Alerta -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Stock Crítico (&lt; 3 und)</span>
                <span class="text-2xl font-black text-rose-600 mt-1 block">14</span>
            </div>
            <div class="w-10 h-10 bg-rose-50 border border-rose-100 rounded-xl flex items-center justify-center text-lg">⚠️</div>
        </div>
        <!-- Valor del Inventario -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Valor Total Estimado</span>
                <span class="text-2xl font-black text-emerald-600 mt-1 block">S/. 8,550.00</span>
            </div>
            <div class="w-10 h-10 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center justify-center text-lg">💵</div>
        </div>
    </div>

    <!-- 🛠️ SECCIÓN DE CONTROL: ACCIONES Y FILTROS -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-slate-100 pb-4 mb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800 m-0">Control de Inventario</h2>
                <p class="text-xs text-slate-400 m-0 mt-0.5">Administra el stock, precios y compatibilidad de fundas y accesorios</p>
            </div>
            
            <!-- Botón para Registrar Nuevo Producto -->
            <button type="button" onclick="abrirModalNuevo()" 
                    class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-all shadow-sm flex items-center gap-2 self-start md:self-auto">
                <span>+</span> NUEVO ACCESORIO
            </button>
        </div>

        <!-- Barra de Búsqueda y Filtros Dinámicos -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="relative sm:col-span-1">
                <input type="text" id="buscar_inventario" autocomplete="off"
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 focus:border-slate-400 rounded-xl text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none transition-colors"
                       placeholder="Buscar por código o modelo...">
                <span class="absolute left-3 top-2.5 text-xs text-slate-400">🔍</span>
            </div>
            <div>
                <select id="filtro_marca" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-600 focus:outline-none focus:border-slate-400 cursor-pointer">
                    <option value="">Filtrar por Marca</option>
                    <option value="apple">Apple (iPhone)</option>
                    <option value="samsung">Samsung</option>
                    <option value="xiaomi">Xiaomi</option>
                </select>
            </div>
            <div>
                <select id="filtro_stock" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-600 focus:outline-none focus:border-slate-400 cursor-pointer">
                    <option value="">Todos los estados</option>
                    <option value="disponible">En Stock Disponible</option>
                    <option value="critico">Stock Bajo / Crítico</option>
                    <option value="agotado">Agotado (Sin Stock)</option>
                </select>
            </div>
        </div>

    </div>

    <!-- 📦 TABLA DE PRODUCTOS GENERAL -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                    <tr>
                        <th class="p-4 w-28">Código</th>
                        <th class="p-4">Descripción / Material</th>
                        <th class="p-4">Compatibilidad (Celular)</th>
                        <th class="p-4 text-right">Precio Venta</th>
                        <th class="p-4 text-center">Stock</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-center w-24">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
   <?php
    $productos = ProductoController::ctrListarProductos();

    foreach ($productos as $key => $value) {
        // Usamos los IDs que ya tienes en el array
        $cat_display = "ID Cat: " . $value["categoria_id"];
        $mod_display = "ID Mod: " . $value["modelo_id"];

        echo '
        <tr class="hover:bg-slate-50/40 transition-colors">
            <td class="p-4 font-mono text-slate-400 font-semibold">'.$value["codigo_barras"].'</td>
            <td class="p-4">
                <span class="block font-bold text-slate-800 text-sm">'.$value["color"].'</span>
                <span class="text-[10px] text-slate-400 font-mono mt-0.5 block">'.$cat_display.'</span>
            </td>
            <td class="p-4">
                <span class="px-2 py-1 bg-slate-100 text-slate-700 rounded text-[11px] font-semibold">'.$mod_display.'</span>
            </td>
            <td class="p-4 text-right font-bold text-slate-900 text-sm">S/. '.$value["precio_venta"].'</td>
            <td class="p-4 text-center font-bold text-slate-800 text-sm">'.$value["stock_actual"].'</td>
            <td class="p-4 text-center">
                <span class="px-2 py-0.5 '.($value["stock_actual"] > 3 ? "bg-emerald-50 text-emerald-600" : "bg-rose-50 text-rose-600").' rounded text-[10px] font-bold tracking-wide uppercase">
                    '.($value["stock_actual"] > 3 ? "Disponible" : "Crítico").'
                </span>
            </td>
            <td class="p-4 text-center">
                <div class="flex items-center justify-center gap-2">
                    <button class="text-slate-400 hover:text-slate-800 text-xs">📝</button>
                    <button class="text-slate-300 hover:text-rose-600 text-xs">🗑️</button>
                </div>
            </td>
        </tr>';
    }
?>
</tbody>
            </table>
        </div>
    </div>

</div>