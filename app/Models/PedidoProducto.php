<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PedidoProducto extends Model
{
    protected $table = 'pedido_productos';

    protected $fillable = ['cliente_id', 'producto_id', 'cantidad', 'precio_total', 'fecha_pedido'];

    protected $casts = [
        'fecha_pedido' => 'date',
        'precio_total' => 'decimal:2',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}