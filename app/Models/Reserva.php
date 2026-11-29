<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $espacio_id
 * @property string $fecha_inicio
 * @property string $fecha_fin
 * @property int $horas
 * @property float $total
 * @property string $metodo_pago
 * @property string|null $comentarios
 * @property string $estado
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Espacio $espacio
 * @property-read \App\Models\Resena|null $resena
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Reserva extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'espacio_id',
        'fecha_inicio',
        'fecha_fin',
        'horas',
        'total',
        'metodo_pago',
        'comentarios',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function espacio()
    {
        return $this->belongsTo(Espacio::class);
    }

    public function resena()
    {
        return $this->hasOne(Resena::class);
    }
}
