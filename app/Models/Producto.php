<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Observers\ProductoObserver;

class Producto extends Model
{   protected $table = 'productos'; // ← AÑADIR
    protected $fillable = ['codigo', 'nombre', 'precio_und', 'stock', 'proveedor_id'];
   


    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(PedidoProducto::class);
    }
    protected static function booted(): void
    {
    static::observe(ProductoObserver::class);
    }
}