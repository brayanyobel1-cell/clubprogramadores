<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyectos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

    <h2 class="fw-bold mb-4">Listado de Proyectos</h2>

    <a href="{{ route('menu') }}" class="btn btn-outline-secondary mb-3">⬅ Volver al Menú</a>

    <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Fecha Inicio</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <td colspan="5" class="text-center text-muted">No hay proyectos registrados aún.</td>
            <tr>
                <td colspan="5" class="text-center text-muted">No hay proyectos registrados aún.</td>
            </tr>
        </tbody>
    </table>

</div>

</body>
</html>
