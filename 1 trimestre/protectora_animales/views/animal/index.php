<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Protectora</title>
</head>
<body>
    <h2>CRUD Protectora</h2>

    <h3>Crear Animal genérico</h3>
    <form method="post" action="index.php?controller=animal&action=storeGeneric">
        Nombre: <input name="nombre">
        Edad: <input name="edad">
        Tipo: <input name="tipo">
        <button type="submit" name="crear_animal">Crear Animal</button>
    </form>

    <h3>Crear Perro</h3>
    <form method="post" action="index.php?controller=animal&action=storePerro">
        Nombre: <input name="nombre">
        Edad: <input name="edad">
        Raza: <input name="raza">
        <button type="submit" name="crear_perro">Crear Perro</button>
    </form>

    <h3>Crear Gato</h3>
    <form method="post" action="index.php?controller=animal&action=storeGato">
        Nombre: <input name="nombre">
        Edad: <input name="edad">
        Color: <input name="color">
        <button type="submit" name="crear_gato">Crear Gato</button>
    </form>

    <hr>

    <h3>Todos los animales</h3>
    <?php foreach ($animales as $a): ?>
        <p>
            <?= htmlspecialchars($a['nombre']) ?> -
            <?= htmlspecialchars($a['edad']) ?> años -
            <?= htmlspecialchars($a['tipo']) ?>
            <a href="index.php?controller=animal&action=delete&id=<?= urlencode($a['id']) ?>">
                Eliminar
            </a>
        </p>
    <?php endforeach; ?>

    <h3>Perros</h3>
    <?php foreach ($perros as $p): ?>
        <p>
            <?= htmlspecialchars($p['nombre']) ?> -
            <?= htmlspecialchars($p['edad']) ?> años -
            <?= htmlspecialchars($p['tipo']) ?> -
            <?= htmlspecialchars($p['raza']) ?>
        </p>
    <?php endforeach; ?>

    <h3>Gatos</h3>
    <?php foreach ($gatos as $g): ?>
        <p>
            <?= htmlspecialchars($g['nombre']) ?> -
            <?= htmlspecialchars($g['edad']) ?> años -
            <?= htmlspecialchars($g['tipo']) ?> -
            <?= htmlspecialchars($g['color']) ?>
        </p>
    <?php endforeach; ?>
</body>
</html>
