@extends('layouts.app') @section('contenido') <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Prestamos</h1>
        <a href="{{ route('prestamos.create') }}" class="btn btn-success">Registrar Nuevo</a>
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
                        <th>id</th>
                        <th>Articulo</th>
                        <th>Solicitante</th>
                        <th>Custodio</th>
                        <th>Estado</th>
                        <th>Fecha Solicitud</th>
                        <th>Fecha Entrega</th>
                        <th>Fecha Limite</th>
                        <th>Fecha Devolución</th>
                        <th>Estado de Devolución</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prestamos as $prestamo)
                    <tr>
                        <td>{{ $prestamo->id }}</td>
                        <td>{{ $prestamo->articulos->nombre }}</td>
                        <td>{{ $prestamo->solicitante->nombre }}</td>
                        <td>{{ $prestamo->custodio->nombre }}</td>
                        <td>{{ $prestamo->estado }}</td>
                        <td>{{ $prestamo->fecha_solicitud }}</td>
                        <td>{{ $prestamo->fecha_entrega }}</td>
                        <td>{{ $prestamo->fecha_limite }}</td>
                        <td>{{ $prestamo->fecha_devolucion }}</td>
                        <td>{{ $prestamo->estado_devolucion }}</td>
                        <td>
                            <a href="{{ route('prestamos.edit', $prestamo->id) }}" class="btn btn-sm btn-primary">Editar</a>
                            <form id="delete-form-{{ $prestamo->id }}" action="{{ route('prestamos.destroy', $prestamo->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                            <a href="{{ route('prestamos.destroy', $prestamo->id) }}" class="btn btn-sm btn-danger" onclick="event.preventDefault(); if(confirm('¿Estás seguro de que deseas eliminar este préstamo?')) { document.getElementById('delete-form-{{ $prestamo->id }}').submit(); }">Eliminar</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
