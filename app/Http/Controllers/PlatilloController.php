<?php
namespace App\Http\Controllers;

use App\Models\Platillo;
use Illuminate\Http\Request;

class PlatilloController extends Controller
{
    public function index()
    {
        $platillos = Platillo::all();
        return response()->json([
            'success' => true,
            'data'    => $platillos,
            'total'   => $platillos->count(),
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'             => 'required|string|max:100',
            'descripcion'        => 'nullable|string',
            'precio'             => 'required|numeric|min:0',
            'categoria'          => 'required|string|max:50',
            'disponible'         => 'boolean',
            'tiempo_preparacion' => 'integer|min:1',
        ]);

        $platillo = Platillo::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Platillo creado exitosamente',
            'data'    => $platillo,
        ], 201);
    }

    public function show(string $id)
    {
        $platillo = Platillo::find($id);

        if (!$platillo) {
            return response()->json([
                'success' => false,
                'message' => 'Platillo no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $platillo,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $platillo = Platillo::find($id);

        if (!$platillo) {
            return response()->json([
                'success' => false,
                'message' => 'Platillo no encontrado',
            ], 404);
        }

        $validated = $request->validate([
            'nombre'             => 'sometimes|string|max:100',
            'descripcion'        => 'nullable|string',
            'precio'             => 'sometimes|numeric|min:0',
            'categoria'          => 'sometimes|string|max:50',
            'disponible'         => 'boolean',
            'tiempo_preparacion' => 'integer|min:1',
        ]);

        $platillo->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Platillo actualizado exitosamente',
            'data'    => $platillo,
        ], 200);
    }

    public function destroy(string $id)
    {
        $platillo = Platillo::find($id);

        if (!$platillo) {
            return response()->json([
                'success' => false,
                'message' => 'Platillo no encontrado',
            ], 404);
        }

        $platillo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Platillo eliminado exitosamente',
        ], 200);
    }
}