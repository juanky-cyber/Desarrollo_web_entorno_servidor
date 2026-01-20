<?php

$libros = [
    ["titulo" => "Harry Potter y la Piedra Filosofal", "autor" => "J.K. Rowling", "anio" => 1997, "disponible" => true],
    ["titulo" => "El Hobbit", "autor" => "J.R.R. Tolkien", "anio" => 1937, "disponible" => true],
    ["titulo" => "1984", "autor" => "George Orwell", "anio" => 1949, "disponible" => false]
];


$usuarios = [
    ["nombre" => "Ana", "edad" => 17, "prestamos" => ["El Hobbit"]],
    ["nombre" => "Carlos", "edad" => 25, "prestamos" => ["1984"]]
];


$nuevoLibro = ["titulo" => "El Principito", "autor" => "Antoine de Saint-Exupéry", "anio" => 1943, "disponible" => true];
array_push($libros, $nuevoLibro);

$nuevoUsuario = ["nombre" => "Lucía", "edad" => 15, "prestamos" => []];
array_push($usuarios, $nuevoUsuario);


function contarLibros($libros) {
    return count($libros);
}

function porcentajePrestados($libros) {
    $prestados = 0;
    foreach ($libros as $libro) {
        if (!$libro["disponible"]) $prestados++;
    }
    return ($prestados / count($libros)) * 100;
}

function usuarioConMasPrestamos($usuarios) {
    $maxPrestamos = 0;
    $usuarioMax = "";
    foreach ($usuarios as $usuario) {
        if (count($usuario["prestamos"]) > $maxPrestamos) {
            $maxPrestamos = count($usuario["prestamos"]);
            $usuarioMax = $usuario["nombre"];
        }
    }
    return $usuarioMax;
}

function prestarLibro(&$libros, &$usuarios, $nombreUsuario, $tituloLibro) {
    foreach ($usuarios as &$u) {
        if ($u["nombre"] == $nombreUsuario) {
            if (count($u["prestamos"]) >= 3) {
                echo "<p>{$nombreUsuario} no puede tomar más libros.</p>";
                return;
            }
            foreach ($libros as &$libro) {
                if ($libro["titulo"] == $tituloLibro) {
                    $esJuvenil = false;
                    if ($u["edad"] < 18) {
                        switch ($libro["titulo"]) {
                            case "Harry Potter y la Piedra Filosofal":
                            case "El Principito":
                                $esJuvenil = true;
                                break;
                        }
                        if (!$esJuvenil) {
                            echo "<p>{$nombreUsuario} solo puede pedir libros juveniles.</p>";
                            return;
                        }
                    }

                    if ($libro["disponible"]) {
                        $libro["disponible"] = false;
                        $u["prestamos"][] = $libro["titulo"];
                        echo "<p>{$nombreUsuario} ha tomado prestado '{$libro['titulo']}'</p>";
                    } else {
                        echo "<p>El libro '{$libro['titulo']}' ya está prestado.</p>";
                    }
                }
            }
        }
    }
}

function devolverLibro(&$libros, &$usuarios, $nombreUsuario, $tituloLibro) {
    foreach ($usuarios as &$u) {
        if ($u["nombre"] == $nombreUsuario) {
            $clave = array_search($tituloLibro, $u["prestamos"]);
            if ($clave !== false) {
                unset($u["prestamos"][$clave]);
                $u["prestamos"] = array_values($u["prestamos"]);
                foreach ($libros as &$libro) {
                    if ($libro["titulo"] == $tituloLibro) {
                        $libro["disponible"] = true;
                        echo "<p>{$nombreUsuario} ha devuelto '{$libro['titulo']}'</p>";
                    }
                }
            }
        }
    }
}

prestarLibro($libros, $usuarios, "Lucía", "Harry Potter y la Piedra Filosofal");
devolverLibro($libros, $usuarios, "Carlos", "1984");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Biblioteca Sencillo</title>
    <style>
        body { font-family: Arial; background-color: #f4f4f4; padding: 20px; }
        h1, h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #aaa; padding: 8px; text-align: left; }
        th { background-color: #ddd; }
    </style>
</head>
<body>

<h1> Biblioteca doble J - Listado General</h1>

<h2>Usuarios y sus préstamos</h2>
<table>
    <tr><th>Nombre</th><th>Edad</th><th>Libros prestados</th></tr>
    <?php
    for ($i = 0; $i < count($usuarios); $i++):
        $u = $usuarios[$i];
    ?>
        <tr>
            <td><?= $u["nombre"] ?></td>
            <td><?= $u["edad"] ?></td>
            <td><?= empty($u["prestamos"]) ? "Ninguno" : implode(", ", $u["prestamos"]) ?></td>
        </tr>
    <?php endfor; ?>
</table>

<h2>Listado de libros</h2>
<table>
    <tr><th>Título</th><th>Autor</th><th>Año</th><th>Estado</th></tr>
    <?php foreach ($libros as $libro):
        $estado = $libro["disponible"] ? "Disponible" : "";
        if (!$libro["disponible"]) {
            foreach ($usuarios as $u) {
                if (in_array($libro["titulo"], $u["prestamos"])) {
                    $estado = "Prestado a " . $u["nombre"];
                    break;
                }
            }
        }
    ?>
        <tr>
            <td><?= $libro["titulo"] ?></td>
            <td><?= $libro["autor"] ?></td>
            <td><?= $libro["anio"] ?></td>
            <td><?= $estado ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Estadísticas</h2>
<ul>
    <li>Total de libros: <?= contarLibros($libros) ?></li>
    <li>Porcentaje prestados: <?= round(porcentajePrestados($libros), 2) ?>%</li>
    <li>Usuario con más préstamos: <?= usuarioConMasPrestamos($usuarios) ?></li>
</ul>

</body>
</html>
