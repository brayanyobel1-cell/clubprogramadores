<!DOCTYPE html>
<html>
<head>
    <title>Programadores</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">Lista de Programadores</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Fecha Registro</th>
            </tr>
        </thead>

        <tbody>
            @foreach($usuarios as $u)
            <tr>
                <td>{{ $u->us_nombre }} {{ $u->us_apellido }}</td>
                <td>{{ $u->us_email }}</td>
                <td>{{ $u->rol->us_nombre ?? 'Sin rol' }}</td>
                <td>{{ $u->fecha_registro }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
