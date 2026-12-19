<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacturaProducto extends Model
{
    protected $table = 'factura_productos';
    protected $fillable = ['factura_id', 'producto_id', 'cantidad', 'precio_und', 'total'];

    protected $casts = [
        'precio_und' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}