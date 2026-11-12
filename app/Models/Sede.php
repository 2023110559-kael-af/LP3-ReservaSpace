<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Sede extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'proveedor_id',
        'nombre',
        'direccion',
        'ciudad',
        'estado',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function espacios()
    {
        return $this->hasMany(Espacio::class);
    }
}
