<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $reserva_id
 * @property int $user_id
 * @property int $espacio_id
 * @property int $puntuacion
 * @property string|null $comentario
 * @property string $created_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Espacio $espacio
 * @property-read \App\Models\Reserva $reserva
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Resena extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'reserva_id',
        'user_id',
        'espacio_id',
        'puntuacion',
        'comentario',
        'created_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function espacio()
    {
        return $this->belongsTo(Espacio::class);
    }

    public function reserva()
    {
        return $this->belongsTo(Reserva::class);
    }
}
