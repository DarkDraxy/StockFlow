@extends('layouts.app') @section('contenido') <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Usuario</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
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
                    <label for="nombre" class="form-label">Nombre del Usuario</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $usuario->nombre }}" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email del Usuario</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ $usuario->email }}" required>
                </div>
                <div class="mb-3">
                    <label for="contacto" class="form-label">Contacto del Usuario</label>
                    <input type="text" class="form-control" id="contacto" name="contacto" value="{{ $usuario->contacto }}" required>
                </div>
                <div class="mb-3">
                    <label for="rol_id" class="form-label">Rol del Usuario</label>
                    <select class="form-control" id="rol_id" name="rol_id" required>
                        <option value="">Seleccionar Rol</option>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->id }}" {{ $usuario->rol_id == $rol->id ? 'selected' : '' }}>{{ $rol->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña <small class="text-muted">(Dejar vacío para mantener la actual)</small></label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>
                <div class="mb-3">
                    <label for="activo" class="form-label">Activo</label>
                    <input type="hidden" name="activo" value="0">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" {{ $usuario->activo ? 'checked' : '' }}>
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>

        </div>
    </div>
@endsection
