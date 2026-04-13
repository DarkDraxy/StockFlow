<!DOCTYPE html>
<html lang="es">
@include('layouts.head')
<body>
    <div id="wrapper">
    @includeIf('layouts.sidebar')


    <div id="content-wrapper" class="d-flex flex-column">
        <main id = "main" class="main">
            @yield('contenido')
        </main>
    </div>
    </div>
</body>
</html>
