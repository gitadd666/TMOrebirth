<?php
require_once __DIR__ . '/../../config/conexionDB.php';
require_once __DIR__ . '/../models/Manga.php';
require_once __DIR__ . '/../models/Capitulo.php';

$idManga = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$manga = null;
$capitulos = [];
$detailError = '';

function formatoFecha($fecha)
{
    if ($fecha instanceof DateTimeInterface) {
        return $fecha->format('d/m/Y');
    }

    if ($fecha === null || $fecha === '') {
        return '';
    }

    return date('d/m/Y', strtotime((string) $fecha));
}

function nombreAutorCompleto($manga)
{
    $partes = [
        $manga['autorNombre'] ?? '',
        $manga['autorApellidoPaterno'] ?? '',
        $manga['autorApellidoMaterno'] ?? ''
    ];

    return trim(implode(' ', array_filter($partes)));
}

try {
    if ($idManga <= 0) {
        $detailError = 'No se recibio un manga valido.';
    } else {
        $manga = Manga::buscarDetallePorId($conn, $idManga);

        if (!$manga) {
            $detailError = 'No se encontro el manga solicitado.';
        } else {
            $capitulos = Capitulo::obtenerPorManga($conn, $idManga);
        }
    }
} catch (RuntimeException $exception) {
    $detailError = $exception->getMessage();
}

$tituloManga = $manga['nombre'] ?? 'Manga no encontrado';
$rutaPortada = $manga ? Manga::obtenerRutaPortadaWeb($manga['rutaPortada']) : '/TMO-rebirth/public/images/mangas/1.jpg';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle Manga</title>

    <link rel="stylesheet" href="/TMO-rebirth/public/css/base.css">
    <link rel="stylesheet" href="/TMO-rebirth/public/css/manga_detail.css">
</head>
<body>

<header>
    <div class="container">
        <h1 class="logo">
            <img src="/TMO-rebirth/public/images/logos/logo.png">
            TMO Rebirth
        </h1>
    </div>
</header>

<main class="container" style="margin-top: 30px;">

<!-- INFO MANGA -->
<section class="manga-info">

    <!-- INFO MANGA -->
    <section style="display: flex; gap: 20px;">

        <img src="<?php echo htmlspecialchars($rutaPortada, ENT_QUOTES, 'UTF-8'); ?>" style="width: 200px; border-radius: 10px;">

        <div>
            <h2><?php echo htmlspecialchars($tituloManga, ENT_QUOTES, 'UTF-8'); ?></h2>
            <?php if ($manga): ?>
                <p><strong>Autor:</strong> <?php echo htmlspecialchars(nombreAutorCompleto($manga), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Fecha:</strong> <?php echo htmlspecialchars(formatoFecha($manga['fechaPublicacion']), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Estado:</strong> <?php echo htmlspecialchars($manga['estado'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Demografia:</strong> <?php echo htmlspecialchars($manga['demografia'], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <p style="margin-top: 10px;">
                <?php echo htmlspecialchars($manga['sinopsis'] ?? $detailError, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        </div>
    </section>

</section>

<!-- CAPITULOS -->
<section class="chapters">

    <section style="margin-top: 30px;">
        <h3>Capitulos</h3>

        <ul style="margin-top: 10px;">

             <div class="chapters-list">

            <?php foreach ($capitulos as $capitulo): ?>
            <a href="lector.php?idCapitulo=<?php echo (int) $capitulo['idCapitulo']; ?>">
                <div class="chapter-item">
                    <span class="chapter-num"><?php echo (int) $capitulo['numero']; ?></span>
                    <span class="chapter-title"><?php echo htmlspecialchars($capitulo['titulo'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="chapter-date"><?php echo htmlspecialchars(formatoFecha($capitulo['fechaPublicacion']), ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            </a>
            <?php endforeach; ?>

            </div>


        </ul>
    </section>

</section>

</main>

</body>
</html>
