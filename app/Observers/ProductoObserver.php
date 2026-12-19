<?php

namespace App\Observers;

use App\Models\Producto;
use App\Models\User;
use Filament\Notifications\Notification;

class ProductoObserver
{
    public function updated(Producto $producto): void
    {
        if ($producto->stock < 100 && $producto->wasChanged('stock')) {
            $this->notificar($producto);
        }
    }

    public function created(Producto $producto): void
    {
        if ($producto->stock < 100) {
            $this->notificar($producto);
        }
    }

    private function notificar(Producto $producto): void
    {
        $admin = User::first();
        if ($admin) {
            Notification::make()
                ->title('⚠️ Stock Bajo')
                ->body("«{$producto->nombre}» tiene {$producto->stock} unidades")
                ->danger()
                ->sendToDatabase($admin);
        }
    }
}