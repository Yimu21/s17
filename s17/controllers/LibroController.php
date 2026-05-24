<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class LibroController extends Controller
{
    /**
     * Devuelve todos los libros con su categoría relacionada.
     */
    public function index(): JsonResponse
    {
        $libros = Libro::with('categoria')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($libro) {
                return [
                    'id'                => $libro->id,
                    'nombre'            => $libro->nombre,
                    'autor'             => $libro->autor,
                    'editorial'         => $libro->editorial,
                    'edicion'           => $libro->edicion,
                    'fecha_lanzamiento' => $libro->fecha_lanzamiento
                                            ? $libro->fecha_lanzamiento->format('d/m/Y')
                                            : null,
                    'imagen_portada'    => $libro->imagen_portada
                                            ? asset('storage/' . $libro->imagen_portada)
                                            : null,
                    'categoria'         => $libro->categoria
                                            ? [
                                                'id'          => $libro->categoria->id,
                                                'nombre'      => $libro->categoria->nombre,
                                                'descripcion' => $libro->categoria->descripcion,
                                              ]
                                            : null,
                ];
            });

        return response()->json($libros);
    }

    /**
     * Registra un nuevo libro con imagen de portada.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombre'            => 'required|string|max:200',
            'autor'             => 'required|string|max:150',
            'editorial'         => 'required|string|max:150',
            'edicion'           => 'required|string|max:50',
            'fecha_lanzamiento' => 'required|date',
            'imagen_portada'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'categoria_id'      => 'required|exists:tblcategorias,id',
        ]);

        // Guardar imagen si se adjuntó
        if ($request->hasFile('imagen_portada')) {
            $validated['imagen_portada'] = $request->file('imagen_portada')
                ->store('portadas', 'public');
        }

        $libro = Libro::create($validated);
        $libro->load('categoria');

        return response()->json([
            'message' => 'Libro registrado exitosamente.',
            'libro'   => $libro,
        ], 201);
    }

    /**
     * Elimina un libro y su imagen del storage.
     */
    public function destroy(Libro $libro): JsonResponse
    {
        if ($libro->imagen_portada) {
            Storage::disk('public')->delete($libro->imagen_portada);
        }

        $libro->delete();

        return response()->json(['message' => 'Libro eliminado.']);
    }
}
