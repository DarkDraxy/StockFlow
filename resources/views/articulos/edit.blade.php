@extends('layouts.app') @section('contenido') <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Articulo</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('articulos.update', $articulo->id) }}" method="POST">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Articulo</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $articulo->nombre }}" required>
                </div>
                <div class="mb-3">
                    <label for="estado" class="form-label">Estado del Articulo</label>
                    <select class="form-control" id="estado" name="estado" required>
                        <option value="">Seleccionar Estado</option>
                        <option value="disponible" {{ $articulo->estado == 'disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="en_prestamo" {{ $articulo->estado == 'en_prestamo' ? 'selected' : '' }}>En Préstamo</option>
                        <option value="mantenimiento" {{ $articulo->estado == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                        <option value="dado_de_baja" {{ $articulo->estado == 'dado_de_baja' ? 'selected' : '' }}>Dado de Baja</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="ubicacion" class="form-label">Ubicación del Articulo</label>
                    <input type="text" class="form-control" id="ubicacion" name="ubicacion" value="{{ $articulo->ubicacion }}" required>
                </div>
                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría del Articulo</label>
                    <select class="form-control" id="categoria_id" name="categoria_id" required>
                        <option value="">Seleccionar Categoría</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ $articulo->categoria_id == $categoria->id ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="activo" class="form-label">Activo</label>
                    <input type="hidden" name="activo" value="0">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" {{ $articulo->activo ? 'checked' : '' }}>
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('articulos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>

        </div>
    </div>
@endsection
