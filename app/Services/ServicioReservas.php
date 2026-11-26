<?php

namespace App\Services;

use App\Models\Cliente;
use App\Models\Reserva;
use App\Models\Salida;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ServicioReservas
{
    /**
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $itemsSolicitados
     */
    public function reservar(int $clienteId, array $itemsSolicitados): Reserva
    {
        $this->validarItemsSolicitados($itemsSolicitados);

        return DB::transaction(function () use ($clienteId, $itemsSolicitados): Reserva {
            $cliente = Cliente::query()->findOrFail($clienteId);
            $salidasBloqueadas = $this->obtenerSalidasBloqueadas($itemsSolicitados);

            $reserva = $this->crearReservaInicial($cliente);

            foreach ($itemsSolicitados as $itemSolicitado) {
                /** @var Salida $salida */
                $salida = $salidasBloqueadas->get($itemSolicitado['salida_id']);
                $cantidadPersonas = (int) $itemSolicitado['cantidad_personas'];

                $this->procesarItemDeReserva($reserva, $salida, $cantidadPersonas);
            }

            $reserva->actualizarTotal();

            return $reserva->load('items');
        });
    }

    /**
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $itemsSolicitados
     */
    private function validarItemsSolicitados(array $itemsSolicitados): void
    {
        if ($itemsSolicitados === []) {
            throw new InvalidArgumentException('La reserva debe incluir al menos una salida.');
        }

        $salidaIds = array_column($itemsSolicitados, 'salida_id');

        if (count($salidaIds) !== count(array_unique($salidaIds))) {
            throw new InvalidArgumentException('No se puede incluir la misma salida más de una vez en la misma reserva.');
        }
    }

    /**
     * @param  array<int, array{salida_id: int, cantidad_personas: int}>  $itemsSolicitados
     * @return Collection<int, Salida>
     */
    private function obtenerSalidasBloqueadas(array $itemsSolicitados): Collection
    {
        $salidaIds = array_column($itemsSolicitados, 'salida_id');

        $salidas = Salida::query()
            ->with('tour')
            ->whereIn('id', $salidaIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        if ($salidas->count() !== count($salidaIds)) {
            throw (new ModelNotFoundException)->setModel(Salida::class);
        }

        return $salidas;
    }

    private function crearReservaInicial(Cliente $cliente): Reserva
    {
        return Reserva::query()->create([
            'cliente_id' => $cliente->id,
            'fecha' => now()->toDateString(),
            'total' => 0,
        ]);
    }

    private function procesarItemDeReserva(Reserva $reserva, Salida $salida, int $cantidadPersonas): void
    {
        $salida->descontarCupos($cantidadPersonas);

        $precioVigente = $salida->obtenerPrecioVigentePorPersona();

        $reserva->agregarItem($salida, $cantidadPersonas, $precioVigente);
    }
}
