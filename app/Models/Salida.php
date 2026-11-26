<?php

namespace App\Models;

use Database\Factories\SalidaFactory;
use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

class Salida extends Model
{
    /** @use HasFactory<SalidaFactory> */
    use HasFactory;

    protected $table = 'salidas';

    protected $fillable = [
        'fecha',
        'cupos_disponibles',
        'tour_id',
        'guia_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'cupos_disponibles' => 'integer',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class, 'tour_id');
    }

    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class, 'guia_id');
    }

    public function tieneCuposSuficientes(int $cantidadPersonas): bool
    {
        return $this->cupos_disponibles >= $cantidadPersonas;
    }

    public function descontarCupos(int $cantidadPersonas): void
    {
        if ($cantidadPersonas <= 0) {
            throw new InvalidArgumentException('La cantidad de personas debe ser mayor a cero.');
        }

        if (! $this->tieneCuposSuficientes($cantidadPersonas)) {
            throw new DomainException("No hay cupos suficientes para la salida #{$this->id}.");
        }

        $this->cupos_disponibles -= $cantidadPersonas;
        $this->save();
    }

    public function obtenerPrecioVigentePorPersona(): float
    {
        return (float) $this->tour->precio_por_persona;
    }
}
