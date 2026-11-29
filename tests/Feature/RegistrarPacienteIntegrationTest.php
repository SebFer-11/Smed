<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrarPacienteIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registra_un_paciente_y_lo_guarda_en_bd(): void
    {
        // Given: datos válidos de un paciente
        $payload = [
            'dni' => '45678912',
            'nombres' => 'Maria',
            'apellidos' => 'Torres Diaz',
            'historia_clinica' => 'HC-000456',
            'sexo' => 'FEMENINO',
        ];

        // When: se solicita registrar al paciente
        $response = $this->postJson('/api/pacientes', $payload);

        // Then: se verifica el registro exitoso
        $response->assertCreated();

        // Se comprueba que el paciente exista en la base de datos
        $this->assertDatabaseHas('pacientes', [
            'dni' => '45678912',
            'historia_clinica' => 'HC-000456',
        ]);
    }
}
