<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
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
