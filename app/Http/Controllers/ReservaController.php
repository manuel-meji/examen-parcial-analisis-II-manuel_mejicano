<?php

namespace App\Http\Controllers;

use App\Services\ServicioReservas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function store(Request $request, ServicioReservas $servicioReservas): JsonResponse
    {
        $datosValidados = $request->validate([
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.salida_id' => ['required', 'integer', 'distinct', 'exists:salidas,id'],
            'items.*.cantidad_personas' => ['required', 'integer', 'min:1'],
        ]);

        $reserva = $servicioReservas->reservar(
            (int) $datosValidados['cliente_id'],
            $datosValidados['items']
        );

        return response()->json($reserva, 201);
    }
}
