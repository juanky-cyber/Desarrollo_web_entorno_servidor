<?php
// Alumno: Juan Carlos Gea Alias

function esc($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$nombre      = '';
$email       = '';
$edad        = '';
$alias       = '';
$comentario  = '';
$errores     = [];
$exito       = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = trim($_POST['nombre'] ?? '');
    if ($nombre === '') {
        $errores['nombre'] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($nombre) < 2) {
        $errores['nombre'] = 'El nombre debe tener al menos 2 caracteres.';
    }

    $email = trim($_POST['email'] ?? '');
    if ($email === '') {
        $errores['email'] = 'El email es obligatorio.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'El email no tiene un formato válido.';
    }

    $edad = $_POST['edad'] ?? '';
    if ($edad === '') {
        $errores['edad'] = 'La edad es obligatoria.';
    } else {
        $edadFiltrada = filter_var(
            $edad,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 10, 'max_range' => 90]]
        );
        if ($edadFiltrada === false) {
            $errores['edad'] = 'La edad debe ser un número entero entre 10 y 90.';
        } else {
            $edad = $edadFiltrada;
        }
    }

    $alias = trim($_POST['alias'] ?? '');
    if ($alias === '') {
        $errores['alias'] = 'El nombre Jedi (alias) es obligatorio.';
    } elseif (!preg_match('/^[A-Za-z][A-Za-z0-9_]{2,15}$/', $alias)) {
        $errores['alias'] = 'El alias debe empezar por letra y tener entre 3 y 16 caracteres, solo letras, números o _.';
    }

    $comentario = trim($_POST['comentario'] ?? '');
    if ($comentario === '') {
        $errores['comentario'] = 'El comentario es obligatorio.';
    } elseif (mb_strlen($comentario) < 10) {
        $errores['comentario'] = 'El comentario debe tener al menos 10 caracteres.';
    }

    if (empty($errores)) {
        $exito = true;

        $nombreLimpio     = trim($nombre);
        $emailLimpio      = trim($email);
        $aliasLimpio      = trim($alias);
        $comentarioLimpio = trim($comentario);

        $linea = sprintf(
            "[%s] Nombre: %s | Email: %s | Edad: %d | Alias: %s | Comentario: %s\n",
            date('Y-m-d H:i:s'),
            $nombreLimpio,
            $emailLimpio,
            $edad,
            $aliasLimpio,
            str_replace(["\r", "\n"], ' ', $comentarioLimpio)
        );

        @file_put_contents(__DIR__ . '/reclutas.txt', $linea, FILE_APPEND | LOCK_EX);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Reclutas Jedi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .campo { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"],
        input[type="email"],
        input[type="number"],
        textarea { width: 300px; max-width: 100%; padding: 6px; }
        textarea { height: 100px; }
        .error { color: darkred; font-size: 0.9em; }
        .ok { padding: 10px; background: #e0ffe0; border: 1px solid #9c9; margin-bottom: 15px; }
        .resumen { margin-top: 15px; padding: 10px; border: 1px solid #ccc; }
    </style>
</head>
<body>

<h1>Registro de Reclutas Jedi</h1>

<?php if ($exito): ?>

    <div class="ok">
        <p>El Consejo Jedi ha recibido tus datos. La Fuerza es fuerte en ti.</p>
    </div>

    <div class="resumen">
        <h2>Datos enviados al Consejo</h2>
        <p><strong>Nombre del aspirante:</strong> <?php echo esc($nombre); ?></p>
        <p><strong>Email de contacto:</strong> <?php echo esc($email); ?></p>
        <p><strong>Edad:</strong> <?php echo esc($edad); ?></p>
        <p><strong>Nombre Jedi (alias):</strong> <?php echo esc($alias); ?></p>
        <p><strong>Comentario al Consejo Jedi:</strong><br>
            <?php echo nl2br(esc($comentario)); ?>
        </p>
    </div>

<?php else: ?>

    <?php if (!empty($errores)): ?>
        <div class="error">
            <p>Revisa los errores marcados en rojo. El Consejo Jedi aún no puede aceptar tu registro.</p>
        </div>
    <?php endif; ?>

    <form action="<?php echo esc($_SERVER['PHP_SELF']); ?>" method="post" novalidate>

        <div class="campo">
            <label for="nombre">1. Nombre del aspirante</label>
            <input type="text" id="nombre" name="nombre"
                   value="<?php echo esc($nombre); ?>">
            <?php if (isset($errores['nombre'])): ?>
                <div class="error"><?php echo esc($errores['nombre']); ?></div>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="email">2. Email de contacto</label>
            <input type="email" id="email" name="email"
                   value="<?php echo esc($email); ?>">
            <?php if (isset($errores['email'])): ?>
                <div class="error"><?php echo esc($errores['email']); ?></div>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="edad">3. Edad</label>
            <input type="number" id="edad" name="edad"
                   value="<?php echo esc($edad); ?>">
            <?php if (isset($errores['edad'])): ?>
                <div class="error"><?php echo esc($errores['edad']); ?></div>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="alias">4. Nombre Jedi (alias)</label>
            <input type="text" id="alias" name="alias"
                   value="<?php echo esc($alias); ?>">
            <?php if (isset($errores['alias'])): ?>
                <div class="error"><?php echo esc($errores['alias']); ?></div>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="comentario">5. Comentario al Consejo Jedi</label>
            <textarea id="comentario" name="comentario"><?php echo esc($comentario); ?></textarea>
            <?php if (isset($errores['comentario'])): ?>
                <div class="error"><?php echo esc($errores['comentario']); ?></div>
            <?php endif; ?>
        </div>

        <button type="submit">Enviar al Consejo Jedi</button>
    </form>

<?php endif; ?>

</body>
</html>
