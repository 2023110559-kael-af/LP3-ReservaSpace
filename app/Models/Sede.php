<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $proveedor_id
 * @property string $nombre
 * @property string $direccion
 * @property string $ciudad
 * @property string $estado
 * @property-read \App\Models\Proveedor $proveedor
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Espacio> $espacios
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Sede extends Model
{
    use HasFactory;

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
