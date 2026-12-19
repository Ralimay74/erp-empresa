<?php

namespace App\Exports;

use App\Models\Cliente;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ClientesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection(): Collection
    {
        return Cliente::all();
    }

    public function headings(): array
    {
        return [
            'DNI',
            'Nombre',
            'Apellidos',
            'Dirección',
            'Teléfono',
            'Email',
            'Fecha Nacimiento',
        ];
    }

    public function map($cliente): array
    {
        return [
            $cliente->dni,
            $cliente->nombre,
            $cliente->apellidos,
            $cliente->direccion,
            $cliente->telefono,
            $cliente->email,
            $cliente->fecha_nacimiento ? \Carbon\Carbon::parse($cliente->fecha_nacimiento)->format('d/m/Y') : '',
        ];
    }
}