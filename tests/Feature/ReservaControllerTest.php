<?php

use App\Models\Cliente;
use App\Models\Salida;
use App\Models\Tour;

test('registra una reserva válida con dos salidas, guarda el precio vigente y descuenta los cupos', function () {
    $cliente = Cliente::factory()->create();
    $tourCanopy = Tour::factory()->create(['precio_por_persona' => 50.00]);
    $tourCatarata = Tour::factory()->create(['precio_por_persona' => 30.00]);

    $primeraSalida = Salida::factory()->for($tourCanopy, 'tour')->create([
        'cupos_disponibles' => 10,
    ]);
    $segundaSalida = Salida::factory()->for($tourCatarata, 'tour')->create([
        'cupos_disponibles' => 8,
    ]);

    $response = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $primeraSalida->id, 'cantidad_personas' => 3],
            ['salida_id' => $segundaSalida->id, 'cantidad_personas' => 2],
        ],
    ]);

    $response->assertCreated();

    $this->assertDatabaseCount('reservas', 1);
    $this->assertDatabaseHas('reservas', [
        'cliente_id' => $cliente->id,
        'total' => 210.00,
    ]);

    $this->assertDatabaseCount('item_reservas', 2);
    $this->assertDatabaseHas('item_reservas', [
        'salida_id' => $primeraSalida->id,
        'cantidad_personas' => 3,
        'precio_unitario' => 50.00,
    ]);
    $this->assertDatabaseHas('item_reservas', [
        'salida_id' => $segundaSalida->id,
        'cantidad_personas' => 2,
        'precio_unitario' => 30.00,
    ]);

    expect($primeraSalida->fresh()->cupos_disponibles)->toBe(7);
    expect($segundaSalida->fresh()->cupos_disponibles)->toBe(6);
});

test('retorna 422, no registra nada y mantiene los cupos de la primera salida cuando la segunda no tiene cupos suficientes', function () {
    $cliente = Cliente::factory()->create();
    $tour = Tour::factory()->create(['precio_por_persona' => 40.00]);

    $primeraSalida = Salida::factory()->for($tour, 'tour')->create([
        'cupos_disponibles' => 10,
    ]);
    $segundaSalida = Salida::factory()->for($tour, 'tour')->create([
        'cupos_disponibles' => 2,
    ]);

    $response = $this->postJson('/reservas', [
        'cliente_id' => $cliente->id,
        'items' => [
            ['salida_id' => $primeraSalida->id, 'cantidad_personas' => 4],
            ['salida_id' => $segundaSalida->id, 'cantidad_personas' => 5],
        ],
    ]);

    $response->assertUnprocessable();

    $this->assertDatabaseCount('reservas', 0);
    $this->assertDatabaseCount('item_reservas', 0);

    expect($primeraSalida->fresh()->cupos_disponibles)->toBe(10);
    expect($segundaSalida->fresh()->cupos_disponibles)->toBe(2);
});
