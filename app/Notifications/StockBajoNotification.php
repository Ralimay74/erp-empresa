<?php

namespace App\Notifications;

use App\Models\Producto;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Filament\Notifications\Notification as FilamentNotification;

class StockBajoNotification extends Notification
{
    use Queueable;

    protected $producto;

    public function __construct(Producto $producto)
    {
        $this->producto = $producto;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'producto_id' => $this->producto->id,
            'nombre' => $this->producto->nombre,
            'stock' => $this->producto->stock,
            'mensaje' => "El producto {$this->producto->nombre} tiene stock bajo ({$this->producto->stock} unidades)",
        ];
    }

    public function toFilament($notifiable): FilamentNotification
    {
        return FilamentNotification::make()
            ->title('⚠️ Stock Bajo')
            ->body("El producto {$this->producto->nombre} tiene solo {$this->producto->stock} unidades")
            ->danger()
            ->persistent();
    }
}