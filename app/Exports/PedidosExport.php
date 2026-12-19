<?php

namespace App\Exports;

use App\Models\PedidoProducto;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class PedidosExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return PedidoProducto::with(['cliente', 'producto'])->get();
    }

    public function headings(): array
    {
        return ['Cliente', 'Producto', 'Cantidad', 'Total', 'Fecha'];
    }

    public function map($pedido): array
    {
        return [
            $pedido->cliente->nombre . ' ' . $pedido->cliente->apellidos,
            $pedido->producto->nombre,
            $pedido->cantidad,
            number_format($pedido->precio_total, 2),
            \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y'),
        ];
    }
}