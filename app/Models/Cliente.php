<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{   protected $table = 'clientes'; // ← AÑADIR 
    protected $fillable = ['dni', 'nombre', 'apellidos', 'direccion', 'telefono', 'email', 'fecha_nacimiento'];
    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];


    public function pedidos(): HasMany
    {
        return $this->hasMany(PedidoProducto::class);
    }
}