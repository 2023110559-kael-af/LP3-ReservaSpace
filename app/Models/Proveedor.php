<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string $nombre_comercial
 * @property string $ruc
 * @property string|null $telefono
 * @property string $estado
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Sede> $sedes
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
