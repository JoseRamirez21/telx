<div class="space-y-6 font-sans antialiased pb-6">

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Marcas Activas</span>
                <span class="text-2xl font-black text-slate-800 mt-1 block">8</span>
            </div>
            <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-lg">🏷️</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Modelos de Celular</span>
                <span class="text-2xl font-black text-slate-800 mt-1 block">114</span>
            </div>
            <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-lg">📱</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Categorías / Gamas</span>
                <span class="text-2xl font-black text-slate-800 mt-1 block">4</span>
            </div>
            <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-lg">✨</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 m-0">Marcas</h2>
                        <p class="text-xs text-slate-400 m-0 mt-0.5">Fabricantes de celulares</p>
                    </div>
                    <button type="button" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-bold rounded-xl transition-all shadow-sm">
                        + AGREGAR
                    </button>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-100">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                            <tr>
                                <th class="p-3">Nombre</th>
                                <th class="p-3 text-center w-20">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3 font-bold text-slate-800">Apple</td>
                                <td class="p-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="text-slate-400 hover:text-slate-800 transition-colors">📝</button>
                                        <button type="button" class="text-slate-300 hover:text-rose-600 transition-colors">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3 font-bold text-slate-800">Samsung</td>
                                <td class="p-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="text-slate-400 hover:text-slate-800 transition-colors">📝</button>
                                        <button type="button" class="text-slate-300 hover:text-rose-600 transition-colors">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3 font-bold text-slate-800">Xiaomi</td>
                                <td class="p-3 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="text-slate-400 hover:text-slate-800 transition-colors">📝</button>
                                        <button type="button" class="text-slate-300 hover:text-rose-600 transition-colors">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 m-0">Modelos de Celulares</h2>
                        <p class="text-xs text-slate-400 m-0 mt-0.5">Compatibilidades específicas para las fundas</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl transition-all shadow-sm flex items-center gap-2 self-start sm:self-auto">
                        <span>+</span> NUEVO MODELO
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                    <div>
                        <select class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-600 focus:outline-none focus:border-slate-400 cursor-pointer">
                            <option value="">Filtrar por Marca</option>
                            <option value="apple">Apple</option>
                            <option value="samsung">Samsung</option>
                        </select>
                    </div>
                    <div class="relative">
                        <input type="text" class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 focus:border-slate-400 rounded-xl text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none transition-colors" placeholder="Buscar modelo...">
                        <span class="absolute left-3 top-2.5 text-xs text-slate-400">🔍</span>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-100">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                            <tr>
                                <th class="p-3.5">Modelo de Dispositivo</th>
                                <th class="p-3.5">Marca Asociada</th>
                                <th class="p-3.5 text-center">Gama</th>
                                <th class="p-3.5 text-center w-24">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3.5 font-bold text-slate-800">iPhone 14 Pro Max</td>
                                <td class="p-3.5 text-slate-500">Apple</td>
                                <td class="p-3.5 text-center">
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 rounded text-[10px] font-bold tracking-wide uppercase">Alta / Premium</span>
                                </td>
                                <td class="p-3.5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="text-slate-400 hover:text-slate-800 transition-colors" title="Editar">📝</button>
                                        <button type="button" class="text-slate-300 hover:text-rose-600 transition-colors" title="Eliminar">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3.5 font-bold text-slate-800">Samsung Galaxy S23 Ultra</td>
                                <td class="p-3.5 text-slate-500">Samsung</td>
                                <td class="p-3.5 text-center">
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 rounded text-[10px] font-bold tracking-wide uppercase">Alta / Premium</span>
                                </td>
                                <td class="p-3.5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="text-slate-400 hover:text-slate-800 transition-colors" title="Editar">📝</button>
                                        <button type="button" class="text-slate-300 hover:text-rose-600 transition-colors" title="Eliminar">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3.5 font-bold text-slate-800">Xiaomi Redmi Note 12</td>
                                <td class="p-3.5 text-slate-500">Xiaomi</td>
                                <td class="p-3.5 text-center">
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold tracking-wide uppercase">Media / Estándar</span>
                                </td>
                                <td class="p-3.5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button type="button" class="text-slate-400 hover:text-slate-800 transition-colors" title="Editar">📝</button>
                                        <button type="button" class="text-slate-300 hover:text-rose-600 transition-colors" title="Eliminar">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>