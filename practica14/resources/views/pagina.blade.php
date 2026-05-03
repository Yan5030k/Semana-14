<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica Laravel</title>
</head>
<body>

    <h1>Datos personales</h1>

    <p><strong>Nombre:</strong> {{ $nombre }}</p>
    <p><strong>Fecha de nacimiento:</strong> {{ $fechaNacimiento }}</p>

    <h2>Comidas favoritas</h2>
    <ul>
        @foreach($comidasFavoritas as $comida)
            <li>{{ $comida }}</li>
        @endforeach
    </ul>

</body>
</html>