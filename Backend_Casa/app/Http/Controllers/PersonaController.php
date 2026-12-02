<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PersonaController extends Controller
{
    public function index()
    {
        return response()->json(Persona::query()->orderBy('id')->get());
    }

    public function show(int $id)
    {
        return response()->json(Persona::findOrFail($id));
    }

    public function store(Request $request)
    {
      
        $persona = new Persona();
        $persona->dni = $datos['dni'];
        $persona->nombre = $datos['nombre'];
        $persona->fecha_nacimiento = $datos['fecha_nacimiento'];
        $persona->save();
     
        
         
    }

    public function update(Request $request, int $id)
    {
        $persona = Persona::findOrFail($id);
        $persona->update($request->validate($this->rules($persona)));

        return response()->json($persona->fresh());
    }

    public function destroy(int $id)
    {
        DB::transaction(function () use ($id) {
            $persona = Persona::lockForUpdate()->findOrFail($id);
            $persona->delete();
        });

        return response()->noContent();
    }

    private function rules(?Persona $persona = null): array
    {
        return [
            'dni' => [
                'required',
                'string',
                'regex:/^[0-9]{13}$/',
                Rule::unique('personas', 'dni')->ignore($persona),
            ],
            'nombre' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function papelera()
    {
        return Persona::onlyTrashed()
        ->orderBy('id')->paginate(10);
    }

    
    public function restaurar($id)
    {
        $persona = DB::transaction(function () use ($id) {
        $registro = Persona::onlyTrashed()
        ->lockForUpdate()->findOrFail($id);
            $registro->restore();
        return $registro;
        });
        return response()->json($persona);
    }

}
