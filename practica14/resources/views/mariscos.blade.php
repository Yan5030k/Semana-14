<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Mariscos</title>
</head>
<body>

    <h1>Catálogo de Mariscos</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mariscos as $marisco)
                <tr>
                    <td>{{ $marisco['id'] }}</td>
                    <td>{{ $marisco['nombre'] }}</td>
                    <td>{{ $marisco['tipo'] }}</td>
                    <td>${{ number_format($marisco['precio'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>