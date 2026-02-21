<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Estudiantes;

class EstudiantesController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiantes::all();
        
        if ($estudiantes->isEmpty()) {
            $data = ['message' => '¡No hay estudiantes registrados!', 
            'status' => 200];

            return response()->json($data, 404);
        }

        $data = ['Estudiante:' => $estudiantes,
        'status' => 200];
    
        return response()->json($data, 200);
    } 

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:email',
            'carrera' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            $data = ['message' => 'Error de validación de los datos del estudiante', 
            'errors' => $validator->errors(),
            'status' => 400];

            return response()->json($data, 400);
        }

        $estudiante = Estudiantes::create([
            'nombre' => $request->nombre, 
            'apellido' => $request->apellido,
            'correo' => $request->correo,
            'carrera' => $request->carrera
        ]); 

        if (!$estudiante) {
            $data = ['message' => '¡Error al crear el nuevo estudiante!', 
            'status' => 500];

            return response()->json($data, 500);
        }

        return response()->json(['message' => '¡Estudiante nuevo creado exitosamente!', 
        'estudiante' => $estudiante], 201);
    }

    public function show($id)
    {
        $estudiante = Estudiantes::find($id);

        if (!$estudiante) {
            $data = ['message' => '¡Estudiante no encontrado!', 
            'status' => 404];

            return response()->json($data, 404);
        }

        $data = ['Estudiante:' => $estudiante,
        'status' => 200];
    
        return response()->json($data, 200);
    }

    public function destroy($id)
    {
        $estudiante = Estudiantes::find($id);

        if (!$estudiante) {
            $data = ['message' => '¡Estudiante no encontrado!', 
            'status' => 404];

            return response()->json($data, 404);
        }

        $estudiante->delete();
        $data = ['message' => '¡Estudiante eliminado exitosamente!',
        'status' => 200];

        return response()->json($data, 200);
    } 

    public function update(Request $request, $id)
    {
        $estudiante = Estudiantes::find($id);

        if (!$estudiante) {
            $data = ['message' => '¡Estudiante no encontrado!', 
            'status' => 404];

            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:estudiantes,email,' . $id,
            'carrera' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            $data = ['message' => '¡Error de validación de los datos del estudiante!', 
            'errors' => $validator->errors(),
            'status' => 400];

            return response()->json($data, 400);
        }

        $estudiante->update([
            'nombre' => $request->nombre, 
            'apellido' => $request->apellido,
            'correo' => $request->correo,
            'carrera' => $request->carrera
        ]); 

        return response()->json(['message' => '¡Estudiante actualizado exitosamente!', 
        'estudiante' => $estudiante], 200);
    }

    public function updatePartial(Request $request, $id)
    {
        $estudiante = Estudiantes::find($id);

        if (!$estudiante) {
            $data = ['message' => '¡Estudiante no encontrado!', 
            'status' => 404];

            return response()->json($data, 404);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'sometimes|required|string|max:255',
            'apellido' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:estudiantes,email,' . $id,
            'carrera' => 'sometimes|required|string|max:255',
        ]);

        if ($validator->fails()) {
            $data = ['message' => '¡Error de validación de los datos del estudiante!', 
            'errors' => $validator->errors(),
            'status' => 400];

            return response()->json($data, 400);
        }

        $estudiante->update($request->only(['nombre', 'apellido', 'email', 'carrera'])); 

        return response()->json(['message' => '¡Estudiante actualizado exitosamente!', 
        'estudiante' => $estudiante], 200);
    }
}
