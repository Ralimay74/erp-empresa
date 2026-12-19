<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Factura {{ $factura->numero }}</title>
<style>
body { font-family: Arial; font-size: 12px; color: #333; }
.header { display: flex; justify-content: space-between; border-bottom: 3px solid #2563eb; padding-bottom: 20px; margin-bottom: 30px; }
.header h1 { color: #2563eb; margin: 0; }
.header .info { text-align: right; }
.datos { display: flex; justify-content: space-between; margin-bottom: 30px; }
.datos div { width: 48%; }
.datos h3 { color: #2563eb; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
table { width: 100%; border-collapse: collapse; margin: 20px 0; }
th { background: #2563eb; color: white; padding: 10px; text-align: left; }
td { padding: 8px; border-bottom: 1px solid #ddd; }
.totales { text-align: right; margin-top: 30px; }
.totales div { margin: 5px 0; }
.totales .total { font-size: 18px; font-weight: bold; color: #2563eb; }
.estado { display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: bold; }
.estado-pendiente { background: #fef3c7; color: #92400e; }
.estado-pagada { background: #d1fae5; color: #065f46; }
.estado-anulada { background: #fee2e2; color: #991b1b; }
</style>
</head>
<body>
<div class="header">
    <div>
        <h1>FACTURA</h1>
        <p><strong>{{ $factura->numero }}</strong></p>
    </div>
    <div class="info">
        <p><strong>ERP Empresa</strong></p>
        <p>C/ Ejemplo 123, Sevilla</p>
        <p>CIF: B12345678</p>
    </div>
</div>

<div class="datos">
    <div>
        <h3>Cliente</h3>
        <p><strong>{{ $factura->cliente->nombre }} {{ $factura->cliente->apellidos }}</strong></p>
        <p>{{ $factura->cliente->direccion }}</p>
        <p>DNI: {{ $factura->cliente->dni }}</p>
        <p>{{ $factura->cliente->email }}</p>
    </div>
    <div style="text-align: right;">
        <h3>Datos factura</h3>
        <p><strong>Fecha:</strong> {{ $factura->fecha_emision->format('d/m/Y') }}</p>
        <p><strong>Estado:</strong> 
            <span class="estado estado-{{ $factura->estado }}">{{ ucfirst($factura->estado) }}</span>
        </p>
    </div>
</div>

<table>
<thead>
<tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Total</th></tr>
</thead>
<tbody>
@foreach($factura->productos as $linea)
<tr>
    <td>{{ $linea->producto->nombre }}</td>
    <td>{{ $linea->cantidad }}</td>
    <td>{{ number_format($linea->precio_und, 2) }} €</td>
    <td>{{ number_format($linea->total, 2) }} €</td>
</tr>
@endforeach
</tbody>
</table>

<div class="totales">
    <div>Subtotal: {{ number_format($factura->subtotal, 2) }} €</div>
    <div>IVA (21%): {{ number_format($factura->iva, 2) }} €</div>
    <div class="total">TOTAL: {{ number_format($factura->total, 2) }} €</div>
</div>

<p style="margin-top: 50px; text-align: center; color: #999; font-size: 10px;">
    Documento generado automáticamente por ERP Empresa - {{ now()->format('d/m/Y H:i') }}
</p>
</body>
</html>