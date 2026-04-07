@extends('layouts.app') @section('contenido') <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Crear Prestamo</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('prestamos.store') }}" method="POST">
                @csrf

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
                            <option value="{{ $articulo->id }}">{{ $articulo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="solicitante_id" class="form-label">Solicitante</label>
                    <select class="form-control" id="solicitante_id" name="solicitante_id" required>
                        <option value="">Seleccionar Solicitante</option>
                        @foreach($solicitantes as $solicitante)
                            <option value="{{ $solicitante->id }}">{{ $solicitante->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="custodio_id" class="form-label">Custodio</label>
                    <select class="form-control" id="custodio_id" name="custodio_id" required>
                        <option value="">Seleccionar Custodio</option>
                        @foreach($custodios as $custodio)
                            <option value="{{ $custodio->id }}">{{ $custodio->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="contacto" class="form-label">Estado</label>
                    <select class="form-control" id="estado" name="estado" required>
                        <option value="">Seleccionar Estado</option>
                        <option value="pendiente">Pendiente</option>
                        <option value="aprobado">Aprobado</option>
                        <option value="entregado">Entregado</option>
                        <option value="devuelto">Devuelto</option>
                        <option value="rechazado">Rechazado</option>
                        <option value="cancelado">Cancelado</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="fecha_solicitud" class="form-label">Fecha Solicitud</label>
                    <input type="date" class="form-control" id="fecha_solicitud" name="fecha_solicitud" required>
                </div>
                <div class="mb-3">
                    <label for="fecha_entrega" class="form-label">Fecha Entrega</label>
                    <input type="date" class="form-control" id="fecha_entrega" name="fecha_entrega" required>
                </div>
                <div class="mb-3">
                    <label for="fecha_limite" class="form-label">Fecha Limite</label>
                    <input type="date" class="form-control" id="fecha_limite" name="fecha_limite" required>
                </div>
                <div class="mb-3">
                    <label for="fecha_devolucion" class="form-label">Fecha Devolución</label>
                    <input type="date" class="form-control" id="fecha_devolucion" name="fecha_devolucion">
                </div>
                <div class="mb-3">
                    <label for="estado_devolucion" class="form-label">Estado de Devolución</label>
                    <input type="text" class="form-control" id="estado_devolucion" name="estado_devolucion">
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('prestamos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>

        </div>
    </div>
@endsection
<!-- //(pendiente,aprobado,entregado,devuelto,rechazado, cancelado) los diferentes estados del préstamo-->
