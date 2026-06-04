<?php
require_once __DIR__ . '/../../config/conexionDB.php';
require_once __DIR__ . '/../models/Manga.php';
require_once __DIR__ . '/../models/Autor.php';

$errors = [];
$successMessage = '';

$idManga = filter_input(INPUT_GET, 'idManga', FILTER_VALIDATE_INT) ?: 0;
$isEdit = $idManga > 0;

$formData = [
    'nombre' => '',
    'sinopsis' => '',
    'fechaPublicacion' => '',
    'autorNombre' => '',
    'autorApellidoPaterno' => '',
    'autorApellidoMaterno' => '',
    'idEstado' => '',
    'idDemografia' => ''
];

$rutaPortadaAnterior = '';

try {
    $estados = Manga::obtenerEstados($conn);
    $demografias = Manga::obtenerDemografias($conn);

    if ($isEdit && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $manga = Manga::buscarPorId($conn, $idManga);

        if (!$manga) {
            $errors[] = 'No se encontro el manga solicitado.';
            $isEdit = false;
            $idManga = 0;
        } else {
            $autor = Autor::buscarPorId($conn, $manga['idAutor']);
            $fechaPublicacion = $manga['fechaPublicacion'];

            $formData = [
                'nombre' => $manga['nombre'],
                'sinopsis' => $manga['sinopsis'],
                'fechaPublicacion' => $fechaPublicacion instanceof DateTimeInterface ? $fechaPublicacion->format('Y-m-d') : substr((string) $fechaPublicacion, 0, 10),
                'autorNombre' => $autor['nombre'] ?? '',
                'autorApellidoPaterno' => $autor['apellidoPaterno'] ?? '',
                'autorApellidoMaterno' => $autor['apellidoMaterno'] ?? '',
                'idEstado' => (string) $manga['idEstado'],
                'idDemografia' => (string) $manga['idDemografia']
            ];

            $rutaPortadaAnterior = $manga['rutaPortada'] ?? '';
        }
    }
} catch (RuntimeException $exception) {
    $estados = $estados ?? [];
    $demografias = $demografias ?? [];
    $errors[] = $exception->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idManga = filter_input(INPUT_POST, 'idManga', FILTER_VALIDATE_INT) ?: 0;
    $accion = $_POST['accion'] ?? 'registrar';
    $isRegisterAction = $accion === 'registrar';
    $isUpdateAction = $accion === 'actualizar';
    $isDeleteAction = $accion === 'eliminar';
    $isEdit = !$isRegisterAction && $idManga > 0;
    $rutaPortadaAnterior = $_POST['rutaPortadaAnterior'] ?? '';

    $formData = [
        'nombre' => trim($_POST['nombre'] ?? ''),
        'sinopsis' => trim($_POST['sinopsis'] ?? ''),
        'fechaPublicacion' => trim($_POST['fechaPublicacion'] ?? ''),
        'autorNombre' => trim($_POST['autorNombre'] ?? ''),
        'autorApellidoPaterno' => trim($_POST['autorApellidoPaterno'] ?? ''),
        'autorApellidoMaterno' => trim($_POST['autorApellidoMaterno'] ?? ''),
        'idEstado' => trim($_POST['idEstado'] ?? ''),
        'idDemografia' => trim($_POST['idDemografia'] ?? '')
    ];

    if (!$isRegisterAction && !$isUpdateAction && !$isDeleteAction) {
        $errors[] = 'Operacion no valida.';
    }

    if (($isUpdateAction || $isDeleteAction) && $formData['nombre'] === '') {
        $errors[] = 'Escribe el nombre del manga para buscar su id.';
    }

    if (($isUpdateAction || $isDeleteAction) && empty($errors)) {
        try {
            $mangaSeleccionado = Manga::buscarPorNombre($conn, $formData['nombre']);

            if (!$mangaSeleccionado) {
                $errors[] = 'No existe un manga registrado con ese nombre.';
                $idManga = 0;
                $isEdit = false;
            } else {
                $idManga = (int) $mangaSeleccionado['idManga'];
                $isEdit = true;
                $rutaPortadaAnterior = $mangaSeleccionado['rutaPortada'] ?? $rutaPortadaAnterior;
            }
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if ($isDeleteAction) {
        if ($idManga <= 0) {
            $errors[] = 'No se encontro el id del manga para eliminar.';
        }

        if (empty($errors)) {
            try {
                Manga::eliminar($conn, $idManga);
                $successMessage = 'Manga eliminado correctamente.';
                $idManga = 0;
                $isEdit = false;
                $rutaPortadaAnterior = '';
                $formData = [
                    'nombre' => '',
                    'sinopsis' => '',
                    'fechaPublicacion' => '',
                    'autorNombre' => '',
                    'autorApellidoPaterno' => '',
                    'autorApellidoMaterno' => '',
                    'idEstado' => '',
                    'idDemografia' => ''
                ];
            } catch (RuntimeException $exception) {
                $errors[] = $exception->getMessage();
            }
        }
    } else {
        if ($isUpdateAction && $idManga <= 0) {
            $errors[] = 'No se encontro el id del manga para actualizar.';
        }

        if ($formData['nombre'] === '') {
            $errors[] = 'El nombre del manga es obligatorio.';
        } elseif (strlen($formData['nombre']) > 150) {
            $errors[] = 'El nombre del manga no puede pasar de 150 caracteres.';
        } elseif (preg_match('/[<>:"\/\\\\|?*]/', $formData['nombre'])) {
            $errors[] = 'El nombre del manga no puede contener caracteres invalidos para archivos.';
        }

        if ($formData['sinopsis'] === '') {
            $errors[] = 'La sinopsis es obligatoria.';
        } elseif (strlen($formData['sinopsis']) > 1500) {
            $errors[] = 'La sinopsis no puede pasar de 1500 caracteres.';
        }

        $fechaValida = DateTime::createFromFormat('Y-m-d', $formData['fechaPublicacion']);
        if ($formData['fechaPublicacion'] === '' || !$fechaValida) {
            $errors[] = 'La fecha de publicacion es obligatoria y debe ser valida.';
        }

        if ($formData['autorNombre'] === '') {
            $errors[] = 'El nombre del autor es obligatorio.';
        } elseif (strlen($formData['autorNombre']) > 100) {
            $errors[] = 'El nombre del autor no puede pasar de 100 caracteres.';
        }

        if ($formData['autorApellidoPaterno'] === '') {
            $errors[] = 'El apellido paterno del autor es obligatorio.';
        } elseif (strlen($formData['autorApellidoPaterno']) > 100) {
            $errors[] = 'El apellido paterno no puede pasar de 100 caracteres.';
        }

        if (strlen($formData['autorApellidoMaterno']) > 100) {
            $errors[] = 'El apellido materno no puede pasar de 100 caracteres.';
        }

        if ($formData['idEstado'] === '' || !ctype_digit($formData['idEstado'])) {
            $errors[] = 'Selecciona un estado valido.';
        }

        if ($formData['idDemografia'] === '' || !ctype_digit($formData['idDemografia'])) {
            $errors[] = 'Selecciona una demografia valida.';
        }

        $archivoPortada = $_FILES['portada'] ?? null;
        $hayPortadaNueva = $archivoPortada && $archivoPortada['error'] !== UPLOAD_ERR_NO_FILE;

        if ($isRegisterAction && !$hayPortadaNueva) {
            $errors[] = 'La portada es obligatoria al registrar un manga.';
        }

        if ($hayPortadaNueva) {
            if ($archivoPortada['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'No se pudo cargar la portada.';
            } else {
                $extension = strtolower(pathinfo($archivoPortada['name'], PATHINFO_EXTENSION));
                $imageInfo = getimagesize($archivoPortada['tmp_name']);

                if (!in_array($extension, ['jpg', 'jpeg'], true) || !$imageInfo || $imageInfo[2] !== IMAGETYPE_JPEG) {
                    $errors[] = 'La portada debe ser una imagen JPG.';
                }
            }
        }
    }

    if (!$isDeleteAction && empty($errors)) {
        try {
            $idAutor = Autor::obtenerOCrear(
                $conn,
                $formData['autorNombre'],
                $formData['autorApellidoPaterno'],
                $formData['autorApellidoMaterno']
            );

            Manga::guardar($conn, [
                'idManga' => $isRegisterAction ? 0 : $idManga,
                'nombre' => $formData['nombre'],
                'sinopsis' => $formData['sinopsis'],
                'fechaPublicacion' => $formData['fechaPublicacion'],
                'idEstado' => (int) $formData['idEstado'],
                'idAutor' => $idAutor,
                'idDemografia' => (int) $formData['idDemografia']
            ]);

            $rutaPortada = Manga::obtenerRutaPortada($formData['nombre']);

            if ($hayPortadaNueva) {
                if (!move_uploaded_file($archivoPortada['tmp_name'], $rutaPortada)) {
                $errors[] = 'El manga fue guardado, pero no se pudo mover la portada.';
            }
            } elseif ($isUpdateAction && $rutaPortadaAnterior !== '' && $rutaPortadaAnterior !== $rutaPortada && file_exists($rutaPortadaAnterior)) {
                rename($rutaPortadaAnterior, $rutaPortada);
            }

            if (empty($errors)) {
                $successMessage = $isUpdateAction ? 'Manga actualizado correctamente.' : 'Manga registrado correctamente.';

                if ($isRegisterAction) {
                    $formData = [
                        'nombre' => '',
                        'sinopsis' => '',
                        'fechaPublicacion' => '',
                        'autorNombre' => '',
                        'autorApellidoPaterno' => '',
                        'autorApellidoMaterno' => '',
                        'idEstado' => '',
                        'idDemografia' => ''
                    ];
                    $idManga = 0;
                    $isEdit = false;
                }
            }
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $isEdit ? 'Editar manga' : 'Registrar manga'; ?> - TMO Rebirth</title>

    <link rel="stylesheet" href="/TMO-rebirth/public/css/base.css">
    <link rel="stylesheet" href="/TMO-rebirth/public/css/home.css">
    <link rel="stylesheet" href="/TMO-rebirth/public/css/manga_crud.css">
</head>
<body>

<header>
    <div class="container">
        <h1 class="logo">
            <img src="/TMO-rebirth/public/images/logos/logo.png" alt="Logo">
            TMO Rebirth
        </h1>
    </div>
</header>

<main class="manga-crud-page">
    <section class="manga-crud-layout container">
        <div class="manga-crud-intro">
            <span class="manga-crud-kicker">Administracion</span>
            <h2><?php echo $isEdit ? 'Editar manga' : 'Registrar manga'; ?></h2>
            <p>Captura los datos principales del manga, registra el autor desde el mismo formulario y sube una portada local en formato JPG.</p>
        </div>

        <section class="manga-crud-card">
            <?php if (!empty($errors)): ?>
                <div class="form-message form-message-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($successMessage !== ''): ?>
                <div class="form-message form-message-success">
                    <p><?php echo htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            <?php endif; ?>

            <form class="manga-crud-form" method="POST" action="/TMO-rebirth/app/views/manga_crud.php<?php echo $isEdit ? '?idManga=' . (int) $idManga : ''; ?>" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="idManga" value="<?php echo (int) $idManga; ?>">
                <input type="hidden" name="rutaPortadaAnterior" value="<?php echo htmlspecialchars($rutaPortadaAnterior, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-grid">
                    <div class="form-field">
                        <label for="nombre">Nombre del manga</label>
                        <input type="text" id="nombre" name="nombre" maxlength="150" value="<?php echo htmlspecialchars($formData['nombre'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="form-field">
                        <label for="fechaPublicacion">Fecha de publicacion</label>
                        <input type="date" id="fechaPublicacion" name="fechaPublicacion" value="<?php echo htmlspecialchars($formData['fechaPublicacion'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>
                </div>

                <div class="form-field">
                    <label for="sinopsis">Sinopsis</label>
                    <textarea id="sinopsis" name="sinopsis" maxlength="1500" rows="6" required><?php echo htmlspecialchars($formData['sinopsis'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <fieldset>
                    <legend>Autor</legend>

                    <div class="form-grid three-columns">
                        <div class="form-field">
                            <label for="autorNombre">Nombre</label>
                            <input type="text" id="autorNombre" name="autorNombre" maxlength="100" value="<?php echo htmlspecialchars($formData['autorNombre'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="autorApellidoPaterno">Apellido paterno</label>
                            <input type="text" id="autorApellidoPaterno" name="autorApellidoPaterno" maxlength="100" value="<?php echo htmlspecialchars($formData['autorApellidoPaterno'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="autorApellidoMaterno">Apellido materno</label>
                            <input type="text" id="autorApellidoMaterno" name="autorApellidoMaterno" maxlength="100" value="<?php echo htmlspecialchars($formData['autorApellidoMaterno'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                    </div>
                </fieldset>

                <div class="form-grid">
                    <div class="form-field">
                        <label for="idEstado">Estado</label>
                        <select id="idEstado" name="idEstado" required>
                            <option value="">Selecciona estado</option>
                            <?php foreach ($estados as $estado): ?>
                                <option value="<?php echo (int) $estado['idEstado']; ?>" <?php echo (string) $estado['idEstado'] === (string) $formData['idEstado'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($estado['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-field">
                        <label for="idDemografia">Demografia</label>
                        <select id="idDemografia" name="idDemografia" required>
                            <option value="">Selecciona demografia</option>
                            <?php foreach ($demografias as $demografia): ?>
                                <option value="<?php echo (int) $demografia['idDemografia']; ?>" <?php echo (string) $demografia['idDemografia'] === (string) $formData['idDemografia'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($demografia['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-field">
                    <label for="portada">Portada JPG</label>
                    <input type="file" id="portada" name="portada" accept=".jpg,.jpeg,image/jpeg" <?php echo $isEdit ? '' : 'required'; ?>>
                </div>

                <div class="form-actions">
                    <div class="crud-buttons">
                        <button type="submit" name="accion" value="registrar">Registrar Manga</button>
                        <button type="submit" name="accion" value="actualizar">Actualizar Manga</button>
                        <button
                            type="submit"
                            name="accion"
                            value="eliminar"
                            formnovalidate
                            onclick="return confirm('Seguro que deseas eliminar este manga?');"
                        >
                            Eliminar Manga
                        </button>
                    </div>
                    <a href="/TMO-rebirth/app/views/home.php">Volver al inicio</a>
                </div>
            </form>
        </section>
    </section>
</main>

</body>
</html>
