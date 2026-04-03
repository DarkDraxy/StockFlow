@extends('layouts.app') @section('contenido') <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Articulos</h1>
        <a href="{{ route('articulos.create') }}" class="btn btn-success">Registrar Nuevo</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Ubicación</th>
                        <th>Categoria</th>
                        <th>Activo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articulos as $articulo)
                    <tr>
                        <td>{{ $articulo->nombre }}</td>
                        <td>{{ $articulo->estado }}</td>
                        <td>{{ $articulo->ubicacion }}</td>
                        <td>{{ $articulo->categoria->nombre }}</td>
                        <td>{{ $articulo->activo ? 'Sí' : 'No' }}</td>
                        <td>
                            <a href="{{ route('articulos.edit', $articulo->id) }}" class="btn btn-sm btn-primary">Editar</a>
                            <form id="delete-form-{{ $articulo->id }}" action="{{ route('articulos.destroy', $articulo->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                            <a href="{{ route('articulos.destroy', $articulo->id) }}" class="btn btn-sm btn-danger" onclick="event.preventDefault(); if(confirm('¿Estás seguro de que deseas eliminar este articulo?')) { document.getElementById('delete-form-{{ $articulo->id }}').submit(); }">Eliminar</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
