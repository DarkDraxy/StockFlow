<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Articulo;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prestamos = Prestamo::with('articulos', 'solicitante', 'custodio')->get();
        return view('prestamos.index', compact('prestamos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $articulos = Articulo::where('estado', 'disponible')->get();
        $usuarios = Usuario::where('activo', true)->get();
        return view('prestamos.create', compact('articulos', 'usuarios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'articulo_id' => 'required|exists:articulos,id',
            'solicitante_id' => 'required|exists:usuarios,id',
            'custodio_id' => 'required|exists:usuarios,id',
            'fecha_limite' => 'required|date|after:today',
        ]);

        // Verificar que el artículo esté disponible
        $articulo = Articulo::findOrFail($request->articulo_id);
        if ($articulo->estado !== 'disponible') {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'El artículo no está disponible para préstamo.');
        }

        $prestamo = new Prestamo($request->all());
        $prestamo->id = (string) Str::uuid();
        $prestamo->estado = 'pendiente';
        $prestamo->fecha_solicitud = now();
        $prestamo->save();

        // Actualizar estado del artículo
        $articulo->update(['estado' => 'en_prestamo']);

        return redirect()->route('prestamos.index')
                         ->with('success', 'Préstamo creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $prestamo = Prestamo::with('articulos', 'solicitante', 'custodio')->findOrFail($id);
        return view('prestamos.show', compact('prestamo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $prestamo = Prestamo::with('articulos', 'solicitante', 'custodio')->findOrFail($id);
        $articulos = Articulo::where('estado', 'disponible')->orWhere('id', $prestamo->articulo_id)->get();
        $usuarios = Usuario::where('activo', true)->get();
        return view('prestamos.edit', compact('prestamo', 'articulos', 'usuarios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'articulo_id' => 'required|exists:articulos,id',
            'solicitante_id' => 'required|exists:usuarios,id',
            'custodio_id' => 'required|exists:usuarios,id',
            'fecha_limite' => 'required|date|after:today',
        ]);

        $prestamo = Prestamo::findOrFail($id);

        // Si cambia el artículo, verificar disponibilidad y actualizar estados
        if ($prestamo->articulo_id !== $request->articulo_id) {
            $nuevoArticulo = Articulo::findOrFail($request->articulo_id);
            if ($nuevoArticulo->estado !== 'disponible') {
                return redirect()->back()
                                 ->withInput()
                                 ->with('error', 'El nuevo artículo no está disponible.');
            }

            // Liberar artículo anterior si no fue devuelto
            if ($prestamo->estado !== 'devuelto') {
                $prestamo->articulos->update(['estado' => 'disponible']);
            }

            // Marcar nuevo artículo como en préstamo
            $nuevoArticulo->update(['estado' => 'en_prestamo']);
        }

        $prestamo->update($request->all());

        return redirect()->route('prestamos.index')
                         ->with('success', 'Préstamo actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prestamo = Prestamo::findOrFail($id);

        // Liberar el artículo si no ha sido devuelto
        if ($prestamo->estado !== 'devuelto') {
            $prestamo->articulos->update(['estado' => 'disponible']);
        }

        $prestamo->delete();

        return redirect()->route('prestamos.index')
                         ->with('success', 'Préstamo eliminado exitosamente.');
    }
}
