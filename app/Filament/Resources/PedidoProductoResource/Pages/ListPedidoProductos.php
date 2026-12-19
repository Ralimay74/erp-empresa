<?php

namespace App\Filament\Resources\PedidoProductoResource\Pages;

use App\Filament\Resources\PedidoProductoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPedidoProductos extends ListRecords
{
    protected static string $resource = PedidoProductoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
