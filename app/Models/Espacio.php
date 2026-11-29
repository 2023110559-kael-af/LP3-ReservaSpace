<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $sede_id
 * @property string $nombre
 * @property string $tipo
 * @property int $capacidad
 * @property float $precio_por_hora
 * @property string|null $descripcion
 * @property string $estado
 * @property-read \App\Models\Sede $sede
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reserva> $reservas
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Resena> $resenas
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Espacio extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'sede_id',
        'nombre',
        'tipo',
        'capacidad',
        'precio_por_hora',
        'descripcion',
        'estado',
    ];

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function resenas()
    {
        return $this->hasMany(Resena::class);
    }

    public function calificacionPromedio(): float
    {
        return (float) ($this->resenas()->avg('puntuacion') ?? 0.0);
    }
}
