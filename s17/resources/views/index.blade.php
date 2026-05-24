<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Editorial</th>
                <th>Género</th>
                <th>Fecha de Publicación</th>
                <th>portada</th>
                <th>categoria_id</th>
            </tr>
        </thead>
        <tbody>
            @foreach($libros as $libro)
            <tr>
                <td>{{ $libro->id }}</td>
                <td>{{ $libro->titulo }}</td>
                <td>{{ $libro->autor }}</td>
                <td>{{ $libro->editorial }}</td>
                <td>{{ $libro->genero }}</td>
                <td>{{ $libro->fpublicacion }}</td>
                <td>{{ $libro->portada }}</td>
                <td>{{ $libro->categoria_id }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>