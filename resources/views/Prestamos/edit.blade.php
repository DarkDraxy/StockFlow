@extends('layouts.app') @section('contenido') <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Editar Prestamo</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('prestamos.update', $prestamo->id) }}" method="POST">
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
                    <label for="articulo_id" class="form-label">Articulo</label>
                    <select class="form-control" id="articulo_id" name="articulo_id" required>
                        <option value="">Seleccionar Articulo</option>
                        @foreach($articulos as $articulo)
                            <option value="{{ $articulo->id }}" {{ $prestamo->articulo_id == $articulo->id ? 'selected' : '' }}>{{ $articulo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Solicitante</label>
                    <select class="form-control" id="solicitante_id" name="solicitante_id" required>
                        <option value="">Seleccionar Solicitante</option>
                        @foreach($solicitantes as $solicitante)
                            <option value="{{ $solicitante->id }}" {{ $prestamo->solicitante_id == $solicitante->id ? 'selected' : '' }}>{{ $solicitante->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="contacto" class="form-label">Custodio</label>
                    <select class="form-control" id="custodio_id" name="custodio_id" required>
                        <option value="">Seleccionar Custodio</option>
                        @foreach($custodios as $custodio)
                            <option value="{{ $custodio->id }}" {{ $prestamo->custodio_id == $custodio->id ? 'selected' : '' }}>{{ $custodio->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="rol_id" class="form-label">Estado</label>
                    <select class="form-control" id="estado" name="estado" required>
                        <option value="pendiente"   {{ $prestamo->estado == 'pendiente'   ? 'selected' : '' }}>Pendiente</option>
                        <option value="aprobado"    {{ $prestamo->estado == 'aprobado'    ? 'selected' : '' }}>Aprobado</option>
                        <option value="entregado"   {{ $prestamo->estado == 'entregado'   ? 'selected' : '' }}>Entregado</option>
                        <option value="devuelto"    {{ $prestamo->estado == 'devuelto'    ? 'selected' : '' }}>Devuelto</option>
                        <option value="rechazado"   {{ $prestamo->estado == 'rechazado'   ? 'selected' : '' }}>Rechazado</option>
                        <option value="cancelado"   {{ $prestamo->estado == 'cancelado'   ? 'selected' : '' }}>Cancelado</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="fecha_solicitud" class="form-label">
                        Fecha Solicitud <small class="text-muted">(Dejar vacío para mantener la actual)</small>
                    </label>
                    <input type="date" class="form-control" id="fecha_solicitud" name="fecha_solicitud"
                        value="{{ $prestamo->fecha_solicitud?->format('Y-m-d') }}">
                </div>

                <div class="mb-3">
                    <label for="fecha_entrega" class="form-label">
                        Fecha Entrega <small class="text-muted">(Dejar vacío para mantener la actual)</small>
                    </label>
                    <input type="date" class="form-control" id="fecha_entrega" name="fecha_entrega"
                        value="{{ $prestamo->fecha_entrega?->format('Y-m-d') }}">
                </div>

                <div class="mb-3">
                    <label for="fecha_limite" class="form-label">
                        Fecha Limite <small class="text-muted">(Dejar vacío para mantener la actual)</small>
                    </label>
                    <input type="date" class="form-control" id="fecha_limite" name="fecha_limite"
                        value="{{ $prestamo->fecha_limite?->format('Y-m-d') }}">
                </div>

                <div class="mb-3">
                    <label for="fecha_devolucion" class="form-label">
                        Fecha Devolución <small class="text-muted">(Dejar vacío para mantener la actual)</small>
                    </label>
                    <input type="date" class="form-control" id="fecha_devolucion" name="fecha_devolucion"
                        value="{{ $prestamo->fecha_devolucion?->format('Y-m-d') }}">
                </div>
                <div class="mb-3">
                    <label for="rol_id" class="form-label">Estado de Devolución</label>
                    <input type="text" class="form-control" id="estado_devolucion" name="estado_devolucion" value="{{ $prestamo->estado_devolucion }}">
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('prestamos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection
