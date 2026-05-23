<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Proyectos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 5px 10px; text-decoration: none; border: 1px solid #ccc; background: #eee; color: #333; border-radius: 3px; display: inline-block; }
        .btn-primary { background: #007bff; color: white; border-color: #007bff; }
        .btn-danger { background: #dc3545; color: white; border-color: #dc3545; cursor: pointer; }
        form { display: inline; }
    </style>
</head>
<body>

    <h2>Listado de Proyectos</h2>
    <a href="{{ route('proyectos.create') }}" class="btn btn-primary">Nuevo Proyecto</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre del Proyecto</th>
            <th>Presupuesto</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        @foreach ($proyectos as $proyecto)
        <tr>
            <td>{{ $proyecto->id }}</td>
            <td>{{ $proyecto->nombre_proyecto }}</td>
            <td>{{ $proyecto->presupuesto }}</td>
            <td>{{ $proyecto->estado_proyecto }}</td>
            <td>
                <a href="{{ route('proyectos.edit', $proyecto->id) }}" class="btn">Editar</a>
                <form action="{{ route('proyectos.destroy', $proyecto->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Seguro de eliminar este proyecto?');">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>

</body>
</html>
