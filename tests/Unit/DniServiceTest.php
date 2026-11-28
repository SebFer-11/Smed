<?php

namespace Tests\Unit;

use App\Services\DniService;
use Tests\TestCase;

class DniServiceTest extends TestCase
{
    private DniService $service;

    protected function setUp(): void
    {
        parent::setUp();

        // GIVEN: Se instancia el servicio de validación de DNI.
        $this->service = new DniService();
    }

    public function test_acepta_dni_valido_de_8_digitos(): void
    {
        // WHEN: Se valida un DNI de 8 dígitos numéricos.
        $resultado = $this->service->validarDni('31265498');

        // THEN: El resultado debe ser verdadero.
        $this->assertTrue($resultado);
    }

    public function test_rechaza_dni_con_menos_de_8_digitos(): void
    {
        // WHEN: Se valida un DNI de 7 dígitos.
        $resultado = $this->service->validarDni('1234567');

        // THEN: El resultado debe ser falso.
        $this->assertFalse($resultado);
    }

    public function test_rechaza_dni_con_mas_de_8_digitos(): void
    {
        // WHEN: Se valida un DNI de 9 dígitos.
        $resultado = $this->service->validarDni('123456789');

        // THEN: El resultado debe ser falso.
        $this->assertFalse($resultado);
    }

    public function test_rechaza_dni_con_caracteres_no_numericos(): void
    {
        // WHEN: Se valida un DNI que contiene letras.
        $resultado = $this->service->validarDni('3126A498');

        // THEN: El resultado debe ser falso.
        $this->assertFalse($resultado);
    }

    public function test_rechaza_dni_vacio(): void
    {
        // WHEN: Se valida una cadena vacía.
        $resultado = $this->service->validarDni('');

        // THEN: El resultado debe ser falso.
        $this->assertFalse($resultado);
    }
}