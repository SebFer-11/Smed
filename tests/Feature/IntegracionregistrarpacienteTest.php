<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class IntegracionregistrarpacienteTest extends TestCase
{
    use DatabaseTransactions;

    public function test_debe_registrar_un_paciente_correctamente(): void
    {
        // Given (Dado que se tienen los datos válidos de un nuevo paciente)
        $dniAleatorio = (string) rand(70000000, 79999999);
        $historiaAleatoria = 'HC-' . rand(1000, 9999);

        $datosPaciente = [
            'dni' => $dniAleatorio,
            'historia_clinica' => $historiaAleatoria,
            'nombres' => 'Maria',
            'apellido_paterno' => 'Torres',
            'apellido_materno' => 'Diaz',
            'edad' => 30,
            'sexo' => 'FEMENINO',
            'seguro' => 'si',
            'codigo_sis' => 'SIS-902341',
            'direccion' => 'Av. La Cultura 123',
        ];

        // When (Cuando se envía la petición POST para registrar al paciente)
        $response = $this->postJson('/api/pacientes', $datosPaciente);

        // Then (Entonces el sistema responde con código 201 y guarda el registro en la BD)
        $response->assertStatus(201)
                 ->assertJsonFragment([
                     'dni' => $dniAleatorio,
                     'historia_clinica' => $historiaAleatoria,
                 ]);

        $this->assertDatabaseHas('pacientes', [
            'dni' => $dniAleatorio,
            'historia_clinica' => $historiaAleatoria,
            'nombres' => 'Maria',
            'sis_estado' => 'ACTIVO',
        ]);
    }
}