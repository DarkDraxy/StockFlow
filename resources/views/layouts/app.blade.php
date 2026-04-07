<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>StockFlow - Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                StockFlow
            </a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('categorias.index') }}">Categorías</a>
                <a class="nav-link" href="{{ route('articulos.index') }}">Artículos</a>
                <a class="nav-link" href="{{ route('prestamos.index') }}">Préstamos</a>
                <a class="nav-link" href="{{ route('roles.index') }}">Roles</a>
                <a class="nav-link" href="{{ route('usuarios.index') }}">Usuarios</a>
                <a class="nav-link" href="{{ route('prestamos.index') }}">Préstamos</a>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @yield('contenido') </main>
</body>
</html>
