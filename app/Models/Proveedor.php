<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends Model
{   protected $table = 'proveedores'; // ← AÑADIR
    protected $fillable = ['nif', 'nombre', 'direccion', 'telefono', 'email'];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }
}