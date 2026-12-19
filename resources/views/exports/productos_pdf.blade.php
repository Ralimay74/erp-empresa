<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Productos</title>
<style>
body { font-family: Arial; font-size: 12px; }
h1 { color: #8b5cf6; text-align: center; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th { background: #8b5cf6; color: white; padding: 10px; text-align: left; }
td { padding: 8px; border-bottom: 1px solid #ddd; }
tr:nth-child(even) { background: #f9fafb; }
</style>
</head>
<body>
<h1>Lista de Productos</h1>
<p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
<table>
<thead><tr><th>Código</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Proveedor</th></tr></thead>
<tbody>
@foreach($productos as $p)
<tr>
<td>{{ $p->codigo }}</td><td>{{ $p->nombre }}</td>
<td>{{ number_format($p->precio_und, 2) }} €</td><td>{{ $p->stock }}</td>
<td>{{ $p->proveedor->nombre ?? '-' }}</td>
</tr>
@endforeach
</tbody></table>
</body></html>