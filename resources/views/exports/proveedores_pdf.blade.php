<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Proveedores</title>
<style>
body { font-family: Arial; font-size: 12px; }
h1 { color: #f59e0b; text-align: center; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th { background: #f59e0b; color: white; padding: 10px; text-align: left; }
td { padding: 8px; border-bottom: 1px solid #ddd; }
tr:nth-child(even) { background: #f9fafb; }
</style>
</head>
<body>
<h1>Lista de Proveedores</h1>
<p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
<table>
<thead><tr><th>NIF</th><th>Nombre</th><th>Dirección</th><th>Teléfono</th><th>Email</th></tr></thead>
<tbody>
@foreach($proveedores as $p)
<tr><td>{{ $p->nif }}</td><td>{{ $p->nombre }}</td><td>{{ $p->direccion }}</td><td>{{ $p->telefono }}</td><td>{{ $p->email }}</td></tr>
@endforeach
</tbody></table>
</body></html>