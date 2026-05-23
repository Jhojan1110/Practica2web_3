<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Proyecto</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; margin-top: 20px; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 15px; background: #28a745; color: white; border: none; cursor: pointer; }
        .btn-link { margin-left: 10px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

    <h2>Agregar Nuevo Proyecto</h2>

    <form action="{{ route('proyectos.store') }}" method="POST">
        @csrf
        <label>Nombre del Proyecto:</label>
        <input type="text" name="nombre_proyecto" required>

        <label>Presupuesto:</label>
        <input type="number" step="0.01" name="presupuesto" required>

        <label>Estado del Proyecto:</label>
        <select name="estado_proyecto" required>
            <option value="Planificado">Planificado</option>
            <option value="En curso">En curso</option>
            <option value="Completado">Completado</option>
            <option value="Cancelado">Cancelado</option>
        </select>

        <button type="submit">Guardar</button>
        <a href="{{ route('proyectos.index') }}" class="btn-link">Cancelar</a>
    </form>

</body>
</html>
