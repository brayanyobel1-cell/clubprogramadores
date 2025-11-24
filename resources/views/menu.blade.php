<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú Principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="fw-bold">Menú Principal</h1>
    <p class="text-muted">Selecciona una opción:</p>

    <div class="row mt-4">

        <div class="col-md-3">
            <a href="{{ route('proyectos.index') }}" class="btn btn-primary w-100 p-3">📁 Proyectos</a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary w-100 p-3">👤 Usuarios</a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('dashboard') }}" class="btn btn-warning w-100 p-3">📊 Dashboard</a>
        </div>

        <div class="col-md-3">
            <a href="/logout" class="btn btn-danger w-100 p-3"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                🚪 Cerrar Sesión
            </a>

            <form id="logout-form" action="/logout" method="POST" style="display: none;">
                @csrf
            </form>
        </div>

    </div>

</div>

</body>
</html>
