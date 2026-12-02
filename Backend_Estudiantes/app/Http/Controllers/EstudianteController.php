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
}
