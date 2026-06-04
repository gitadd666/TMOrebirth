<?php
session_start();
require_once __DIR__ . '/../../config/conexionDB.php';
require_once __DIR__ . '/../models/Manga.php';

$usuarioNombre = $_SESSION['usuario_nombre'] ?? null;
$mangas = [];
$homeError = '';

try {
    $mangas = Manga::obtenerTodos($conn);
} catch (RuntimeException $exception) {
    $homeError = $exception->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TMO Rebirth</title>

    <!-- CSS -->
<link rel="stylesheet" href="/TMO-rebirth/public/css/base.css">
<link rel="stylesheet" href="/TMO-rebirth/public/css/home.css">
<script src="/TMO-rebirth/public/js/home.js" defer></script>
</head>
<body>

<header>
    <div class="container">

<h1 class="logo">
    <img src="/TMO-rebirth/public/images//logos/logo.png" alt="Logo">
    TMO Rebirth
</h1>
<?php if ($usuarioNombre !== null): ?>
    <p class="header-welcome">
        Bienvenido, <?php echo htmlspecialchars($usuarioNombre, ENT_QUOTES, 'UTF-8'); ?>
    </p>
<?php endif; ?>
    </div>
</header>

<section class="top-bar">
    <div class="container">
        <form class="search" id="searchForm">
            <input type="text" id="mangaSearch" placeholder="Buscar manga..." autocomplete="off">
        </form>

        <nav class="user-nav">
            <?php if ($usuarioNombre !== null): ?>
                <span class="user-session">Sesion activa</span>
            <?php else: ?>
                <a href="/TMO-rebirth/app/views/login.php">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</section>

<main>
    <section class="manga-list">
        <h2>Últimos mangas</h2>

        <div class="grid">

            <?php foreach ($mangas as $manga): ?>
                <a href="/TMO-rebirth/app/views/manga_detail.php?id=<?php echo (int) $manga['idManga']; ?>">
                    <article class="card">
                        <img src="<?php echo htmlspecialchars(Manga::obtenerRutaPortadaWeb($manga['rutaPortada']), ENT_QUOTES, 'UTF-8'); ?>" alt="">
                        <h3><?php echo htmlspecialchars($manga['nombre'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    </article>
                </a>
            <?php endforeach; ?>
           
        </div>

        <p class="no-results" id="noResults" <?php echo empty($mangas) || $homeError !== '' ? 'style="display: block;"' : ''; ?>>
            <?php echo $homeError !== '' ? htmlspecialchars($homeError, ENT_QUOTES, 'UTF-8') : 'No se encontraron mangas.'; ?>
        </p>
    </section>
</main>

</body>
</html>
