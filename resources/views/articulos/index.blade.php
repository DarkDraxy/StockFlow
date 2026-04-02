@extends('layouts.app') @section('contenido') <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Inventario de Activos</h1>
        <a href="{{ route('articulos.create') }}" class="btn btn-success">Registrar Nuevo</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articulos as $articulo)
                    <tr>
                        <td>{{ $articulo->nombre }}</td>
                        <td>{{ optional($articulo->categoria)->nombre ?? 'Sin categoría' }}</td>
                        <td>
                            <span class="badge bg-info">{{ $articulo->estado }}</span>
                        </td>
                        <td>
                            <a href="{{ route('articulos.edit', $articulo->id) }}" class="btn btn-sm btn-primary">Editar</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
