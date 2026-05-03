<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Cereales</title>
</head>
<body>

    <h1>Catálogo de Cereales</h1>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Marca</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cereales as $cereal)
                <tr>
                    <td>{{ $cereal['id'] }}</td>
                    <td>{{ $cereal['nombre'] }}</td>
                    <td>{{ $cereal['marca'] }}</td>
                    <td>${{ number_format($cereal['precio'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>