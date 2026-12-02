<?php
namespace App\Http\Controllers;
use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::orderBy('id')->get();

        return response()->json($personas, 200);
    }

    public function show(int $id)
    {
        $persona = Persona::findOrFail($id);

        return response()->json($persona, 200);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'dni' => ['required', 'regex:/^[0-9]{13}$/', 'unique:personas,dni'],
            'nombre' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $persona = Persona::create($datos);

        return response()->json($persona, 201);
    }
}
