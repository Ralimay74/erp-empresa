<x-filament-panels::page>
    {{-- Tarjetas de estadísticas con degradados --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Clientes --}}
        <div class="bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Clientes</p>
                    <p class="text-4xl font-bold mt-2">{{ \App\Models\Cliente::count() }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-blue-100 text-xs mt-4">+10% vs mes anterior</p>
        </div>

        {{-- Productos --}}
        <div class="bg-gradient-to-br from-purple-500 to-purple-700 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Total Productos</p>
                    <p class="text-4xl font-bold mt-2">{{ \App\Models\Producto::count() }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
            <p class="text-purple-100 text-xs mt-4">+2 nuevos esta semana</p>
        </div>

        {{-- Ingresos --}}
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">Ingresos del mes</p>
                    <p class="text-4xl font-bold mt-2">
                        {{ number_format(\App\Models\PedidoProducto::whereMonth('fecha_pedido', now()->month)->whereYear('fecha_pedido', now()->year)->sum('precio_total'), 2) }} €
                    </p>
                </div>
                <div class="bg-white/20 p-3 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-emerald-100 text-xs mt-4">+15% vs mes anterior</p>
        </div>

        {{-- Stock bajo --}}
        <div class="bg-gradient-to-br from-red-500 to-red-700 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Stock Bajo</p>
                    <p class="text-4xl font-bold mt-2">{{ \App\Models\Producto::where('stock', '<', 100)->count() }}</p>
                </div>
                <div class="bg-white/20 p-3 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
            </div>
            <p class="text-red-100 text-xs mt-4">Requiere atención</p>
        </div>
    </div>

    {{-- Gráficos --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Ventas por mes --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📊 Ventas por mes</h3>
            <canvas id="ventasChart" height="200"></canvas>
        </div>

        {{-- Productos más vendidos --}}
        <div class="bg-white rounded-2xl p-6 shadow-lg">
            <h3 class="text-lg font-bold text-gray-800 mb-4">🏆 Productos más vendidos</h3>
            <canvas id="productosChart" height="200"></canvas>
        </div>
    </div>

    {{-- Últimos pedidos --}}
    <div class="bg-white rounded-2xl p-6 shadow-lg">
        <h3 class="text-lg font-bold text-gray-800 mb-4">🛒 Últimos Pedidos</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-50 to-purple-50 border-b-2 border-blue-200">
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Cliente</th>
                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Producto</th>
                        <th class="text-center py-3 px-4 font-semibold text-gray-700">Cantidad</th>
                        <th class="text-right py-3 px-4 font-semibold text-gray-700">Total</th>
                        <th class="text-center py-3 px-4 font-semibold text-gray-700">Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(\App\Models\PedidoProducto::with(['cliente', 'producto'])->latest()->take(10)->get() as $pedido)
                        <tr class="border-b hover:bg-blue-50 transition-colors">
                            <td class="py-3 px-4">
                                <span class="font-medium text-gray-800">{{ $pedido->cliente->nombre }} {{ $pedido->cliente->apellidos }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-medium">
                                    {{ $pedido->producto->nombre }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-bold">
                                    {{ $pedido->cantidad }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-emerald-600">
                                {{ number_format($pedido->precio_total, 2) }} €
                            </td>
                            <td class="py-3 px-4 text-center text-gray-600">
                                {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    @php
        $ventasPorMes = \App\Models\PedidoProducto::selectRaw('strftime("%m", fecha_pedido) as mes, SUM(precio_total) as total')
            ->whereYear('fecha_pedido', now()->year)
            ->groupBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        $mesesNombres = ['01'=>'Ene','02'=>'Feb','03'=>'Mar','04'=>'Abr','05'=>'May','06'=>'Jun',
                         '07'=>'Jul','08'=>'Ago','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dic'];

        $labelsMeses = array_values($mesesNombres);
        $dataMeses = [];
        foreach ($mesesNombres as $key => $label) {
            $dataMeses[] = $ventasPorMes[$key] ?? 0;
        }

        $topProductos = \App\Models\PedidoProducto::selectRaw('producto_id, SUM(cantidad) as total')
            ->groupBy('producto_id')
            ->orderByDesc('total')
            ->take(5)
            ->get()
            ->map(fn($p) => ['nombre' => $p->producto->nombre, 'total' => $p->total]);
    @endphp

    const meses = @json($labelsMeses);
    const ventasData = @json($dataMeses);
    const productosData = @json($topProductos);

    // Gráfico de barras - Ventas por mes
    new Chart(document.getElementById('ventasChart'), {
        type: 'bar',
        data: {
            labels: meses,
            datasets: [{
                label: 'Ventas (€)',
                data: ventasData,
                backgroundColor: 'rgba(16, 185, 129, 0.6)',
                borderColor: 'rgb(16, 185, 129)',
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Gráfico de dona - Top productos
    new Chart(document.getElementById('productosChart'), {
        type: 'doughnut',
        data: {
            labels: productosData.map(p => p.nombre),
            datasets: [{
                data: productosData.map(p => p.total),
                backgroundColor: ['#3b82f6', '#8b5cf6', '#10b981', '#f59e0b', '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>