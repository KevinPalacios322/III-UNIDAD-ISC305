<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Estudiante;
class EstudianteController extends Controller
{
    public function index()
    {
        // Lógica para obtener todos los estudiantes
        $estudiantes = Estudiante::all();
        return response()->json($estudiantes);
    }

    public function show($id)
    {
        // Lógica para obtener un estudiante por su ID
        $estudiante = Estudiante::find($id);
        return response()->json($estudiante);

    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'dni' => 'required|string|max:13|unique:estudiantes',
            'nombre' => 'required|string|max:50',
            'fecha_nacimiento' => 'required|date_format:Y-m-d',
        ]);

        $estuidante = new Estudiante();
        $estuidante->dni = $datos['dni'];
        $estuidante->nombre = $datos['nombre'];
        $estuidante->fecha_nacimiento = $datos['fecha_nacimiento'];
        $estuidante->save();

        return response()->json($estuidante, 201);
    }
}
