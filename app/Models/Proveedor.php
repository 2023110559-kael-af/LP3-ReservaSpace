<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Proveedor extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $table = 'proveedores';

    protected $fillable = [
        'user_id',
        'nombre_comercial',
        'ruc',
        'telefono',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sedes()
    {
        return $this->hasMany(Sede::class);
    }
}
