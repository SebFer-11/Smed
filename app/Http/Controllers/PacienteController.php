<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PacienteController extends Controller
{
    public function store(Request $request)
    {
        // Validaciones equivalentes a las que tenías en JS
        $validated = $request->validate([
            'dni' => 'required|digits:8|unique:pacientes,dni',
            'historia_clinica' => 'required|string|unique:pacientes,historia_clinica',
            'nombres' => 'required|string',
            'apellido_paterno' => 'required|string',
            'apellido_materno' => 'nullable|string',
            'edad' => 'required|integer|min:0|max:105',
            'sexo' => 'nullable|string',
            'seguro' => 'nullable|string',
            'codigo_sis' => 'nullable|string',
            'direccion' => 'required|string',
        ]);

        $fechaNacimiento = Carbon::now()->subYears($validated['edad'])->format('Y-m-d');

        $id = DB::table('pacientes')->insertGetId([
            'dni' => $validated['dni'],
            'codigo_sis' => $validated['codigo_sis'] ?? null,
            'historia_clinica' => $validated['historia_clinica'],
            'nombres' => $validated['nombres'],
            'apellido_paterno' => $validated['apellido_paterno'],
            'apellido_materno' => $validated['apellido_materno'] ?? null,
            'fecha_nacimiento' => $fechaNacimiento,
            'sexo' => isset($validated['sexo']) ? strtoupper($validated['sexo']) : null,
            'direccion' => $validated['direccion'],
            'sis_estado' => ($validated['seguro'] ?? '') === 'si' ? 'ACTIVO' : null,
        ]);

        

        $paciente = DB::table('pacientes')->where('id', $id)->first();

        return response()->json($paciente, 201);
    }


    public function show(string $dni)
    {
        $paciente = DB::table('pacientes')->where('dni', $dni)->first();

        if (!$paciente) {
            return response()->json([
                'message' => 'No se encontró ningún paciente registrado con ese DNI.'
            ], 404);
        }

        return response()->json($paciente, 200);
    }
}