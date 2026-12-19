<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Facturas</title>
<style>
body { font-family: Arial; font-size: 12px; }
h1 { color: #2563eb; text-align: center; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th { background: #2563eb; color: white; padding: 10px; text-align: left; }
td { padding: 8px; border-bottom: 1px solid #ddd; }
tr:nth-child(even) { background: #f9fafb; }
.estado { padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: bold; }
.pagada { background: #d1fae5; color: #065f46; }
.pendiente { background: #fef3c7; color: #92400e; }
.anulada { background: #fee2e2; color: #991b1b; }
</style>
</head>
<body>
<h1>Facturas</h1>
<p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
<table>
<thead>
<tr><th>Número</th><th>Cliente</th><th>Subtotal</th><th>IVA</th><th>Total</th><th>Estado</th><th>Fecha</th></tr>
</thead>
<tbody>
@foreach($facturas as $f)
<tr>
    <td>{{ $f->numero }}</td>
    <td>{{ $f->cliente->nombre }} {{ $f->cliente->apellidos }}</td>
    <td>{{ number_format($f->subtotal, 2) }} €</td>
    <td>{{ number_format($f->iva, 2) }} €</td>
    <td><strong>{{ number_format($f->total, 2) }} €</strong></td>
    <td><span class="estado {{ $f->estado }}">{{ ucfirst($f->estado) }}</span></td>
    <td>{{ $f->fecha_emision->format('d/m/Y') }}</td>
</tr>
@endforeach
</tbody>
</table>
</body>
</html>
