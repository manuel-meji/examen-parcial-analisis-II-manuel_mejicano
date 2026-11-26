<?php

namespace App\Models;

use Database\Factories\ItemReservaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ItemReserva extends Pivot
{
    /** @use HasFactory<ItemReservaFactory> */
    use HasFactory;

    public $incrementing = true;

    protected $table = 'item_reservas';

    protected $fillable = [
        'cantidad_personas',
        'precio_unitario',
        'reserva_id',
        'salida_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cantidad_personas' => 'integer',
            'precio_unitario' => 'decimal:2',
        ];
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class, 'reserva_id');
    }

    public function salida(): BelongsTo
    {
        return $this->belongsTo(Salida::class, 'salida_id');
    }

    public function calcularSubtotal(): float
    {
        return round($this->cantidad_personas * (float) $this->precio_unitario, 2);
    }
}
