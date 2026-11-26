<?php

namespace App\Models;

use Database\Factories\ReservaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use InvalidArgumentException;

class Reserva extends Model
{
    /** @use HasFactory<ReservaFactory> */
    use HasFactory;

    protected $table = 'reservas';

    protected $fillable = [
        'fecha',
        'total',
        'cliente_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ItemReserva::class, 'reserva_id');
    }

    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'item_reservas', 'reserva_id', 'salida_id')
            ->using(ItemReserva::class)
            ->withPivot(['id', 'cantidad_personas', 'precio_unitario'])
            ->withTimestamps();
    }

    public function agregarItem(Salida $salida, int $cantidadPersonas, float $precioUnitario): ItemReserva
    {
        if ($cantidadPersonas <= 0) {
            throw new InvalidArgumentException('La cantidad de personas debe ser mayor a cero.');
        }

        if ($precioUnitario < 0) {
            throw new InvalidArgumentException('El precio unitario no puede ser negativo.');
        }

        /** @var ItemReserva $item */
        $item = $this->items()->create([
            'salida_id' => $salida->id,
            'cantidad_personas' => $cantidadPersonas,
            'precio_unitario' => $precioUnitario,
        ]);

        return $item;
    }

    public function calcularTotal(): float
    {
        return round(
            (float) $this->items()->get()->sum(fn (ItemReserva $item): float => $item->calcularSubtotal()),
            2
        );
    }

    public function actualizarTotal(): void
    {
        $this->total = $this->calcularTotal();
        $this->save();
    }
}
