<?php

namespace App\Exports;

use App\Models\Producto;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductosExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return Producto::with('proveedor')->get();
    }

    public function headings(): array
    {
        return ['Código', 'Nombre', 'Precio', 'Stock', 'Proveedor'];
    }

    public function map($producto): array
    {
        return [
            $producto->codigo,
            $producto->nombre,
            number_format($producto->precio_und, 2),
            $producto->stock,
            $producto->proveedor->nombre ?? 'Sin proveedor',
        ];
    }
}