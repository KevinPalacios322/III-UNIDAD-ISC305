<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $persona = Persona::create($request->validate($this->rules()));

        return response()->json($persona, 201);
    }

    public function update(Request $request, int $id)
    {
        $persona = Persona::findOrFail($id);
        $persona->update($request->validate($this->rules($persona)));

        return response()->json($persona->fresh());
    }

    public function destroy(int $id)
    {
        Persona::findOrFail($id)->delete();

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
}
