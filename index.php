<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encuesta de Programación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h2 class="mb-4 text-center">Encuesta de Programación</h2>

        <?php
        $archivo = "resultados.txt";
        $opciones = ['PHP', 'Python', 'JavaScript', 'Java'];

        if (isset($_POST['votar'])) {
            $respuesta = $_POST['lenguaje'];
            // Guardar la respuesta en el archivo
            file_put_contents($archivo, $respuesta.PHP_EOL, FILE_APPEND);
        }

        // Leer resultados
        $resultados = file_exists($archivo) ? file($archivo, FILE_IGNORE_NEW_LINES) : [];
        $total = count($resultados);
        $conteo = array_count_values($resultados);
        ?>



        <form method="post" class="mb-3">
            <p>¿Cuál es tu lenguaje de programación favorito?</p>
            <?php foreach ($opciones as $op) : ?>
                <div class="form-check">
                    <input type="radio" name="lenguaje" value="<?= $op ?>" class="form-check-input" id="<?= $op ?>" required>
                    <label class="form-check-label" for="<?= $op ?>"><?= $op ?></label>
                </div>
            <?php endforeach; ?>
            <button type="submit" name="votar" class="btn btn-primary mt-3 w-100">Votar</button>
        </form>



        <?php if ($total > 0) : ?>
            <h4>Resultados:</h4>
            <?php foreach ($opciones as $op) : 
                $porcentaje = isset($conteo[$op]) ? round(($conteo[$op]/$total)*100, 2) : 0;
            ?>
                <div class="mb-2"><?= $op ?>: <?= $porcentaje ?>%</div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
