<div class="flex flex-col lg:flex-row gap-5 h-[calc(100vh-2rem)] font-sans antialiased text-slate-600">
    
    <div class="flex-1 bg-blue-50/30 p-5 rounded-xl border border-blue-100/70 shadow-sm flex flex-col justify-between overflow-hidden">
        
        <div>
            <div class="flex items-center justify-between mb-4 border-b border-blue-100/60 pb-3">
                <div>
                    <h2 class="text-base font-bold text-slate-800 m-0">Terminal de Ventas (POS)</h2>
                    <p class="text-xs text-slate-400 m-0 mt-0.5">Control de salida de accesorios</p>
                </div>
                <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 rounded-md text-[11px] font-bold tracking-wide flex items-center gap-1.5 font-mono">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span> ONLINE
                </span>
            </div>

            <div class="mb-3">
                <div class="relative">
                    <input type="text" id="buscar_producto" autofocus autocomplete="off"
                           class="w-full pl-9 pr-4 py-2 bg-white border border-blue-100/80 focus:border-blue-300 rounded-lg text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none transition-colors"
                           placeholder="Escanear código o buscar case...">
                    <span class="absolute left-3 top-2.5 text-xs text-slate-400">🔍</span>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto my-2 border border-blue-100/50 bg-white/80 rounded-lg custom-scrollbar relative min-h-[250px]">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="sticky top-0 bg-slate-50 text-slate-400 font-bold border-b border-slate-100 z-10">
                    <tr>
                        <th class="p-3">Accesorio / Modelo</th>
                        <th class="p-3 text-center w-28">Cantidad</th>
                        <th class="p-3 text-right w-24">Precio</th>
                        <th class="p-3 text-right w-24">Importe</th>
                        <th class="p-3 text-center w-12"></th>
                    </tr>
                </thead>
                <tbody id="carrito_cuerpo" class="divide-y divide-slate-100 text-slate-600 font-medium">
                    </tbody>
            </table>
            
            <div id="carrito_vacio" class="hidden flex-col items-center justify-center py-16 text-center absolute inset-0 m-auto">
                <span class="text-2xl">🛒</span>
                <p class="text-xs font-bold text-slate-400 m-0 mt-1">El carrito está vacío</p>
            </div>
        </div>

        <div class="pt-2.5 border-t border-blue-100/60 flex items-center justify-between text-[10px] font-mono text-slate-400">
            <span>F1 Cobro rápido</span>
            <span>Atendido por: <strong class="text-slate-500"><?= $_SESSION['nombre'] ?? 'Personal' ?></strong></span>
        </div>
    </div>

    <div class="w-full lg:w-80 bg-blue-50/30 p-5 rounded-xl border border-blue-100/70 shadow-sm flex flex-col justify-between overflow-hidden">
        
        <div class="space-y-4">
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1 font-mono">Cliente</label>
                <div class="bg-white border border-blue-100/60 rounded-lg p-2 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700">Público General</span>
                    <span class="text-[10px] text-slate-400 font-mono">00000000</span>
                </div>
            </div>

            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-2 font-mono">Método de Pago</label>
                <input type="hidden" id="metodo_pago" value="efectivo">
                
                <div class="grid grid-cols-2 gap-1.5">
                    <button type="button" id="btn-efectivo" onclick="cambiarMetodoPago('efectivo')" class="py-2 bg-white border-2 border-slate-800 text-slate-800 font-bold rounded-lg flex items-center justify-center gap-1.5 transition-all text-xs">
                        <span>💵</span> Efectivo
                    </button>
                    <button type="button" id="btn-tarjeta" onclick="cambiarMetodoPago('tarjeta')" class="py-2 bg-white border border-slate-200 text-slate-500 rounded-lg flex items-center justify-center gap-1.5 transition-all text-xs">
                        <span>💳</span> Tarjeta
                    </button>
                    <button type="button" id="btn-yape" onclick="cambiarMetodoPago('yape')" class="py-2 bg-white border border-slate-200 text-slate-500 rounded-lg flex items-center justify-center gap-1.5 transition-all text-xs">
                        <span>📱</span> Yape
                    </button>
                    <button type="button" id="btn-plin" onclick="cambiarMetodoPago('plin')" class="py-2 bg-white border border-slate-200 text-slate-500 rounded-lg flex items-center justify-center gap-1.5 transition-all text-xs">
                        <span>📲</span> Plin
                    </button>
                </div>
            </div>

            <div id="contenedor_vuelto" class="bg-white border border-blue-100/40 rounded-lg p-3 space-y-2">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-500 font-medium">Paga con:</span>
                    <div class="relative">
                        <span class="absolute left-2 top-1 text-slate-400 font-mono text-[11px]">S/.</span>
                        <input type="number" id="paga_con" class="w-20 text-right bg-slate-50 border border-slate-200 focus:border-slate-400 pl-6 pr-2 py-0.5 rounded font-bold font-mono text-slate-800 outline-none text-xs" value="30.00">
                    </div>
                </div>
                <div class="flex justify-between items-center text-xs pt-1.5 border-t border-slate-100">
                    <span class="text-slate-400">Su Vuelto:</span>
                    <span id="vuelto_texto" class="font-bold font-mono text-slate-700">S/. 5.00</span>
                </div>
            </div>
        </div>

        <div class="border-t border-blue-100/60 pt-3 mt-4 space-y-3">
            <div class="space-y-1 font-mono text-[11px] text-slate-400">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span id="txt_subtotal">S/. 21.19</span>
                </div>
                <div class="flex justify-between">
                    <span>IGV (18%):</span>
                    <span id="txt_igv">S/. 3.81</span>
                </div>
                <div class="flex justify-between items-baseline pt-1 border-t border-dashed border-blue-100 mt-1">
                    <span class="text-xs font-bold text-slate-700 font-sans">Total Neto:</span>
                    <span id="txt_total" class="text-xl font-black text-slate-800">S/. 25.00</span>
                </div>
            </div>

            <button type="button" id="btn_procesar_venta" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 active:scale-[0.99] font-bold text-white text-xs rounded-lg transition-all flex items-center justify-center gap-1.5 shadow-sm">
                <span>⚡</span> CONFIRMAR VENTA
            </button>
        </div>

    </div>
</div>

<script>
let listadoCarrito = [
    { id: 101, descripcion: "Case Silicone Premium", compatibilidad: "iPhone 13 Pro", precio: 25.00, cantidad: 1 }
];

function renderizarCarrito() {
    const cuerpo = document.getElementById('carrito_cuerpo');
    const vacio = document.getElementById('carrito_vacio');
    
    if (listadoCarrito.length === 0) {
        cuerpo.innerHTML = '';
        vacio.classList.remove('hidden');
        vacio.classList.add('flex');
        calcularMontosTotales(0);
        return;
    }
    
    vacio.classList.remove('flex');
    vacio.classList.add('hidden');
    
    let tablaHTML = '';
    listadoCarrito.forEach((item, i) => {
        let totalFila = item.precio * item.cantidad;
        tablaHTML += `
        <tr class="hover:bg-blue-50/20 transition-colors">
            <td class="p-3">
                <span class="block font-bold text-slate-700 text-xs">${item.descripcion}</span>
                <span class="text-[10px] text-slate-400">Model: ${item.compatibilidad}</span>
            </td>
            <td class="p-3 text-center">
                <div class="inline-flex items-center gap-1.5 bg-white p-0.5 rounded border border-slate-200">
                    <button type="button" onclick="alterarCantidad(${i}, -1)" class="w-5 h-5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-[10px] font-bold rounded flex items-center justify-center text-slate-600">-</button>
                    <span class="w-5 text-center font-bold text-xs text-slate-700">${item.cantidad}</span>
                    <button type="button" onclick="alterarCantidad(${i}, 1)" class="w-5 h-5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-[10px] font-bold rounded flex items-center justify-center text-slate-600">+</button>
                </div>
            </td>
            <td class="p-3 text-right font-medium text-slate-500">S/. ${item.precio.toFixed(2)}</td>
            <td class="p-3 text-right font-bold text-slate-700">S/. ${totalFila.toFixed(2)}</td>
            <td class="p-3 text-center">
                <button type="button" onclick="quitarItem(${i})" class="text-slate-300 hover:text-rose-500 transition-colors text-[11px]">❌</button>
            </td>
        </tr>`;
    });
    
    cuerpo.innerHTML = tablaHTML;
    let sumaTodo = listadoCarrito.reduce((acc, p) => acc + (p.precio * p.cantidad), 0);
    calcularMontosTotales(sumaTodo);
}

function alterarCantidad(posicion, operador) {
    listadoCarrito[posicion].cantidad += operador;
    if (listadoCarrito[posicion].cantidad <= 0) {
        quitarItem(posicion);
    } else {
        renderizarCarrito();
    }
}

function quitarItem(posicion) {
    listadoCarrito.splice(posicion, 1);
    renderizarCarrito();
}

function calcularMontosTotales(totalVenta) {
    let sub = totalVenta / 1.18;
    let impuesto = totalVenta - sub;
    
    document.getElementById('txt_subtotal').innerText = `S/. ${sub.toFixed(2)}`;
    document.getElementById('txt_igv').innerText = `S/. ${impuesto.toFixed(2)}`;
    document.getElementById('txt_total').innerText = `S/. ${totalVenta.toFixed(2)}`;
    
    procesarVueltoEfectivo();
}

function procesarVueltoEfectivo() {
    let totalPagar = parseFloat(document.getElementById('txt_total').innerText.replace('S/. ', '')) || 0;
    let pagoCliente = parseFloat(document.getElementById('paga_con').value) || 0;
    let vuelto = pagoCliente - totalPagar;
    
    const elementoTextoVuelto = document.getElementById('vuelto_texto');
    if (vuelto < 0) {
        elementoTextoVuelto.innerText = "S/. 0.00";
        elementoTextoVuelto.style.color = "#ef4444"; 
    } else {
        elementoTextoVuelto.innerText = `S/. ${vuelto.toFixed(2)}`;
        elementoTextoVuelto.style.color = "#1e293b"; 
    }
}

function cambiarMetodoPago(forma) {
    document.getElementById('metodo_pago').value = forma;
    
    const metodos = ['efectivo', 'tarjeta', 'yape', 'plin'];
    metodos.forEach(m => {
        const btn = document.getElementById(`btn-${m}`);
        btn.className = "py-2 bg-white border text-slate-500 rounded-lg flex items-center justify-center gap-1.5 transition-all text-xs";
        btn.style.borderColor = "#e2e8f0";
        btn.style.fontWeight = "500";
        btn.style.color = "#64748b";
    });
    
    const btnActivo = document.getElementById(`btn-${forma}`);
    btnActivo.className = "py-2 bg-white border-2 text-slate-800 rounded-lg flex items-center justify-center gap-1.5 transition-all text-xs";
    btnActivo.style.borderColor = "#1e293b";
    btnActivo.style.fontWeight = "700";

    const bloqueVuelto = document.getElementById('contenedor_vuelto');
    if (forma === 'efectivo') {
        bloqueVuelto.style.display = "block";
    } else {
        bloqueVuelto.style.display = "none";
    }
}

document.getElementById('paga_con').addEventListener('input', procesarVueltoEfectivo);

document.getElementById('btn_procesar_venta').addEventListener('click', () => {
    if (listadoCarrito.length === 0) {
        alert("El carrito no tiene cases agregados.");
        return;
    }
    alert("¡Excelente! Venta registrada correctamente.");
    listadoCarrito = [];
    renderizarCarrito();
});

document.addEventListener("DOMContentLoaded", () => {
    renderizarCarrito();
});
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>