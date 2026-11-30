<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IntegracionconsultarpacienteTest extends TestCase
{
    use DatabaseTransactions;

    public function test_debe_consultar_un_paciente_por_su_dni(): void
    {
        // Given (Dado que existe un paciente registrado en la base de datos de Supabase)
        $dniPrueba = (string) rand(70000000, 79999999);
        $historiaPrueba = 'HC-CONS-' . rand(1000, 9999);

        DB::table('pacientes')->insert([
            'dni' => $dniPrueba,
            'codigo_sis' => 'SIS-884512',
            'historia_clinica' => $historiaPrueba,
            'nombres' => 'Juan Carlos',
            'apellido_paterno' => 'Pérez',
            'apellido_materno' => 'Quispe',
            'fecha_nacimiento' => '1992-05-14',
            'sexo' => 'MASCULINO',
            'direccion' => 'Av. El Sol 450',
            'sis_estado' => 'ACTIVO',
        ]);

        // When (Cuando se realiza una petición GET al endpoint de consulta por DNI)
        $response = $this->getJson("/api/pacientes/{$dniPrueba}");

        // Then (Entonces el sistema responde con código 200 y retorna los datos del paciente)
        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'dni' => $dniPrueba,
                     'historia_clinica' => $historiaPrueba,
                     'nombres' => 'Juan Carlos',
                     'apellido_paterno' => 'Pérez',
                     'sis_estado' => 'ACTIVO',
                 ]);
    }
}