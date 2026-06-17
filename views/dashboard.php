<div class="space-y-6 font-sans antialiased pb-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Ventas de Hoy</span>
                <span class="text-2xl font-black text-emerald-600 mt-1 block">S/. 1,420.00</span>
            </div>
            <div class="w-10 h-10 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center justify-center text-lg">💰</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Órdenes Totales</span>
                <span class="text-2xl font-black text-slate-800 mt-1 block">48</span>
            </div>
            <div class="w-10 h-10 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-lg">⚡</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Alertas de Stock</span>
                <span class="text-2xl font-black text-rose-600 mt-1 block">14</span>
            </div>
            <div class="w-10 h-10 bg-rose-50 border border-rose-100 rounded-xl flex items-center justify-center text-lg">⚠️</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block font-mono">Clientes Registrados</span>
                <span class="text-2xl font-black text-blue-600 mt-1 block">189</span>
            </div>
            <div class="w-10 h-10 bg-blue-50 border border-blue-100 rounded-xl flex items-center justify-center text-lg">👥</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 m-0">Actividad Reciente</h2>
                        <p class="text-xs text-slate-400 m-0 mt-0.5">Últimas salidas procesadas en tiempo real por el POS</p>
                    </div>
                    <span class="text-[11px] font-mono font-bold text-slate-400 bg-slate-50 px-2 py-1 rounded-lg">Moneda: PEN</span>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-100">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                            <tr>
                                <th class="p-3.5 w-24">Código POS</th>
                                <th class="p-3.5">Cliente</th>
                                <th class="p-3.5 text-center">Método</th>
                                <th class="p-3.5 text-right w-24">Monto</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3.5 font-mono text-slate-400 font-bold">#VTA-0891</td>
                                <td class="p-3.5 font-bold text-slate-800">Público General</td>
                                <td class="p-3.5 text-center">
                                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded text-[10px] font-bold tracking-wide uppercase">💵 Efectivo</span>
                                </td>
                                <td class="p-3.5 text-right font-bold text-slate-900">S/. 25.00</td>
                            </tr>
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3.5 font-mono text-slate-400 font-bold">#VTA-0890</td>
                                <td class="p-3.5 font-bold text-slate-800">Público General</td>
                                <td class="p-3.5 text-center">
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-600 rounded text-[10px] font-bold tracking-wide uppercase">📱 Yape</span>
                                </td>
                                <td class="p-3.5 text-right font-bold text-slate-900">S/. 60.00</td>
                            </tr>
                            <tr class="hover:bg-slate-50/40 transition-colors">
                                <td class="p-3.5 font-mono text-slate-400 font-bold">#VTA-0889</td>
                                <td class="p-3.5 font-bold text-slate-800">Público General</td>
                                <td class="p-3.5 text-center">
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold tracking-wide uppercase">💳 Tarjeta</span>
                                </td>
                                <td class="p-3.5 text-right font-bold text-slate-900">S/. 35.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="border-b border-slate-100 pb-4 mb-4">
                    <h2 class="text-lg font-bold text-slate-800 m-0">Lo Más Vendido</h2>
                    <p class="text-xs text-slate-400 m-0 mt-0.5">Top cases con mayor rotación</p>
                </div>

                <div class="space-y-3.5">
                    <div class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-amber-50 text-amber-600 font-bold text-xs flex items-center justify-center font-mono">1º</span>
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Case Silicone Premium</span>
                                <span class="text-[10px] text-slate-400">iPhone 13 Pro</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-600 font-mono">42 und</span>
                    </div>
                    <div class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-500 font-bold text-xs flex items-center justify-center font-mono">2º</span>
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Case Space Transparente</span>
                                <span class="text-[10px] text-slate-400">iPhone 14 Pro Max</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-600 font-mono">29 und</span>
                    </div>
                    <div class="flex items-center justify-between p-2 rounded-xl hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-center gap-3">
                            <span class="w-6 h-6 rounded-lg bg-amber-700/5 text-amber-800 font-bold text-xs flex items-center justify-center font-mono">3º</span>
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Magnetic Ring Armor</span>
                                <span class="text-[10px] text-slate-400">Xiaomi Redmi Note 12</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-slate-600 font-mono">18 und</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>