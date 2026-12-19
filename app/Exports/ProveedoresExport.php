<?php

namespace App\Exports;

use App\Models\Proveedor;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProveedoresExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return Proveedor::all();
    }

    public function headings(): array
    {
        return ['NIF', 'Nombre', 'Dirección', 'Teléfono', 'Email'];
    }

    public function map($proveedor): array
    {
        return [
            $proveedor->nif,
            $proveedor->nombre,
            $proveedor->direccion,
            $proveedor->telefono,
            $proveedor->email,
        ];
    }
}