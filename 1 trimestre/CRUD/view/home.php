<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD HERENCIA + POLIMORFISMO</title>
</head>
<body>
    <h1>CRUD HERENCIA + POLIMORFISMO</h1>

    <form method="post">
        Nombre: <input name="nombre_u" required>
        Email: <input name="email_u" type="email" required>
        Password: <input name="password_u" required>
        <button type="submit" name="crear_usuario">Crear Usuario</button>
    </form>

    <br>

    <form method="post">
        Nombre: <input name="nombre_a" required>
        Email: <input name="email_a" type="email" required>
        Password: <input name="password_a" required>
        Curso: <input name="curso_a" required>
        <button type="submit" name="crear_alumno">Crear Alumno</button>
    </form>

    <br>

    <form method="post">
        Nombre: <input name="nombre_p" required>
        Email: <input name="email_p" type="email" required>
        Password: <input name="password_p" required>
        Departamento: <input name="departamento_p" required>
        <button type="submit" name="crear_profesor">Crear Profesor</button>
    </form>

    <hr>

    <h2>Usuarios</h2>
    <?php foreach ($usuarios as $u): ?>
        <p>
            <?= htmlspecialchars($u['nombre']) ?> - <?= htmlspecialchars($u['email']) ?>
            <a href="?eliminar_usuario=<?= $u['id'] ?>" onclick="return confirm('¿Eliminar usuario?')">🗑</a>
        </p>
    <?php endforeach; ?>

    <h2>Alumnos</h2>
    <?php foreach ($alumnos as $a): ?>
        <p>
            <?= htmlspecialchars($a['nombre']) ?> - <?= htmlspecialchars($a['email']) ?>
            (Curso: <?= htmlspecialchars($a['curso']) ?>)
            <a href="?eliminar_alumno=<?= $a['id'] ?>" onclick="return confirm('¿Eliminar alumno?')">🗑</a>
        </p>
    <?php endforeach; ?>

    <h2>Profesores</h2>
    <?php foreach ($profesores as $p): ?>
        <p>
            <?= htmlspecialchars($p['nombre']) ?> - <?= htmlspecialchars($p['email']) ?>
            (Depto: <?= htmlspecialchars($p['departamento']) ?>)
            <a href="?eliminar_profesor=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar profesor?')">🗑</a>
        </p>
    <?php endforeach; ?>
</body>
</html>
