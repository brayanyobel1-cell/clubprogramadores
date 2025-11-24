<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container text-center mt-5">
    <h1 class="mb-4 fw-bold">Bienvenido al Sistema de Programadores</h1>

    <p class="lead">Gestiona usuarios, proyectos, equipos, eventos y más.</p>

    @auth
        <a href="{{ route('menu') }}" class="btn btn-primary mt-3">Ir al Menú</a>
    @else
        <a href="/login" class="btn btn-success mt-3">Iniciar Sesión</a>
        <a href="/register" class="btn btn-outline-primary mt-3">Registrarse</a>
    @endauth
</div>

</body>
</html>
