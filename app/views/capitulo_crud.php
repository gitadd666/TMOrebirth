
<?php

require_once __DIR__ . '/../../config/conexionDB.php';
require_once __DIR__ . '/../models/Capitulo.php';

$mensaje = '';
$error = '';

$mangas = Capitulo::obtenerMangas($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    try
    {
        $accion = $_POST['accion'] ?? '';

        if ($accion === 'registrar' || $accion === 'actualizar')
        {
            $idCapitulo = (int)($_POST['idCapitulo'] ?? 0);

            $datos = [
                'idCapitulo' => $idCapitulo,
                'numero' => (int)$_POST['numero'],
                'titulo' => trim($_POST['titulo']),
                'fechaPublicacion' => $_POST['fechaPublicacion'],
                'idManga' => (int)$_POST['idManga']
            ];

            Capitulo::guardar($conn, $datos);

            $mangaSeleccionado = null;

            foreach ($mangas as $m)
            {
                if ($m['idManga'] == $datos['idManga'])
                {
                    $mangaSeleccionado = $m;
                    break;
                }
            }

            if ($mangaSeleccionado !== null)
            {
                $nombreManga = trim($mangaSeleccionado['nombre']);

                $rutaDestino =
                    $_SERVER['DOCUMENT_ROOT'] .
                    '/TMO-rebirth/storage/' .
                    $nombreManga .
                    '/Capitulo ' .
                    $datos['numero'];

                if (!is_dir($rutaDestino))
                {
                    mkdir($rutaDestino, 0777, true);
                }

                if (
                    isset($_FILES['paginas']) &&
                    !empty($_FILES['paginas']['tmp_name'])
                )
                {
                    foreach ($_FILES['paginas']['tmp_name'] as $indice => $tmp)
                    {
                        if (!is_uploaded_file($tmp))
                        {
                            continue;
                        }

                        $nombreArchivo =
                            basename($_FILES['paginas']['name'][$indice]);

                        move_uploaded_file(
                            $tmp,
                            $rutaDestino . DIRECTORY_SEPARATOR . $nombreArchivo
                        );
                    }
                }
            }

            $mensaje = 'Capítulo guardado correctamente.';
        }

        if ($accion === 'eliminar')
        {
            $idCapitulo = (int)$_POST['idCapitulo'];

            Capitulo::eliminar($conn, $idCapitulo);

            $mensaje = 'Capítulo eliminado correctamente.';
        }
    }
    catch (Exception $e)
    {
        $error = $e->getMessage();
    }
}

$mangas = Capitulo::obtenerMangas($conn);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Capítulo</title>

    <link rel="stylesheet" href="/TMO-rebirth/public/css/base.css">
    <link rel="stylesheet" href="/TMO-rebirth/public/css/manga_crud.css">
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

<main class="manga-crud-page">

    <div class="container">

        <div class="manga-crud-layout">

            <section class="manga-crud-intro">

                <span class="manga-crud-kicker">
                    Administración
                </span>

                <h2>Registrar Capítulo</h2>

                <p>
                    Registra, actualiza o elimina capítulos.
                    Selecciona un manga existente y carga la carpeta completa
                    que contiene las páginas del capítulo.
                </p>

            </section>

            <section class="manga-crud-card">

                <form
                    class="manga-crud-form"
                    method="POST"
                    enctype="multipart/form-data">

                    <input
                        type="hidden"
                        name="idCapitulo"
                        id="idCapitulo"
                        value="0">

                    <div class="form-field">

                        <label>Manga</label>

                        <select
                            name="idManga"
                            required>

                            <option value="">
                                Seleccione un manga
                            </option>

                            <?php foreach ($mangas as $manga): ?>

                                <option
                                    value="<?= $manga['idManga'] ?>">

                                    <?= htmlspecialchars($manga['nombre']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="form-grid">

                        <div class="form-field">

                            <label>Número</label>

                            <input
                                type="number"
                                name="numero"
                                min="1"
                                required>

                        </div>

                        <div class="form-field">

                            <label>Fecha publicación</label>

                            <input
                                type="date"
                                name="fechaPublicacion"
                                required>

                        </div>

                    </div>

                    <div class="form-field">

                        <label>Título</label>

                        <input
                            type="text"
                            name="titulo"
                            maxlength="150"
                            required>

                    </div>

                    <fieldset>

                        <legend>Páginas</legend>

                        <div class="form-field">

                            <label>
                                Selecciona la carpeta completa del capítulo
                            </label>

                            <input
                                type="file"
                                name="paginas[]"
                                webkitdirectory
                                directory
                                multiple>

                        </div>

                    </fieldset>

                    <div class="form-actions">

                        <div class="crud-buttons">

                            <button
                                type="submit"
                                name="accion"
                                value="registrar">

                                Registrar

                            </button>

                            <button
                                type="submit"
                                name="accion"
                                value="actualizar">

                                Actualizar

                            </button>

                            <button
                                type="submit"
                                name="accion"
                                value="eliminar">

                                Eliminar

                            </button>

                        </div>

                    </div>

                </form>

            </section>

        </div>

    </div>

</main>

</body>
</html>