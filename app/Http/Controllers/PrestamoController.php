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

        $solicitantes = Usuario::where('rol_id', 3)->get();
        $custodios = Usuario::where('rol_id', 2)->get();
        return view('prestamos.create', compact('articulos', 'solicitantes', 'custodios'));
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
        $solicitantes = Usuario::where('rol_id', 3)->get();
        $custodios = Usuario::where('rol_id', 2)->get();
        return view('prestamos.edit', compact('prestamo', 'articulos', 'solicitantes', 'custodios'));
    }


    public function update(Request $request, string $id)
    {

        $request->validate([
            'articulo_id'    => 'required|exists:articulos,id',
            'solicitante_id' => 'required|exists:usuarios,id',
            'custodio_id'    => 'required|exists:usuarios,id',
            'estado'         => 'required|in:pendiente,aprobado,entregado,devuelto,rechazado,cancelado',
            'fecha_limite'   => 'nullable|date',
        ]);

        $prestamo = Prestamo::findOrFail($id);
        if ($prestamo->articulo_id != $request->articulo_id) {
            $nuevoArticulo = Articulo::findOrFail($request->articulo_id);
            if ($nuevoArticulo->estado !== 'disponible') {
                return redirect()->back()
                                ->withInput()
                                ->with('error', 'El nuevo artículo no está disponible.');
            }

            if ($prestamo->estado !== 'devuelto') {
                Articulo::where('id', $prestamo->articulo_id)
                        ->update(['estado' => 'disponible']);
            }

            $nuevoArticulo->update(['estado' => 'en_prestamo']);
        }

        $data = [
            'articulo_id'       => $request->articulo_id,
            'solicitante_id'    => $request->solicitante_id,
            'custodio_id'       => $request->custodio_id,
            'estado'            => $request->estado,
            'estado_devolucion' => $request->estado_devolucion,
        ];

        if ($request->filled('fecha_solicitud'))  $data['fecha_solicitud']  = $request->fecha_solicitud;
        if ($request->filled('fecha_entrega'))    $data['fecha_entrega']    = $request->fecha_entrega;
        if ($request->filled('fecha_limite'))     $data['fecha_limite']     = $request->fecha_limite;
        if ($request->filled('fecha_devolucion')) $data['fecha_devolucion'] = $request->fecha_devolucion;

        $prestamo->update($data);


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
            Articulo::where('id', $prestamo->articulo_id)
                    ->update(['estado' => 'disponible']);
        }

        $prestamo->delete();

        return redirect()->route('prestamos.index')
                         ->with('success', 'Préstamo eliminado exitosamente.');
    }
}
