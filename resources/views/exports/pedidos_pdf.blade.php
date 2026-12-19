<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Pedidos</title>
<style>
body { font-family: Arial; font-size: 12px; }
h1 { color: #10b981; text-align: center; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th { background: #10b981; color: white; padding: 10px; text-align: left; }
td { padding: 8px; border-bottom: 1px solid #ddd; }
tr:nth-child(even) { background: #f9fafb; }
</style>
</head>
<body>
<h1>Lista de Pedidos</h1>
<p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
<table>
<thead><tr><th>Cliente</th><th>Producto</th><th>Cantidad</th><th>Total</th><th>Fecha</th></tr></thead>
<tbody>
@foreach($pedidos as $p)
<tr>
<td>{{ $p->cliente->nombre }} {{ $p->cliente->apellidos }}</td>
<td>{{ $p->producto->nombre }}</td><td>{{ $p->cantidad }}</td>
<td>{{ number_format($p->precio_total, 2) }} €</td>
<td>{{ \Carbon\Carbon::parse($p->fecha_pedido)->format('d/m/Y') }}</td>
</tr>
@endforeach
</tbody></table>
</body></html>