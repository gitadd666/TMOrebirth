<?php
session_start();

$usuarioNombre = $_SESSION['usuario_nombre'] ?? null;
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

            <a href="/TMO-rebirth/app/views/manga_detail.php">
                <article class="card">
                    <img src="/TMO-rebirth/public/images/mangas/1.jpg" alt="">
                    <h3>Attack On Titan</h3>
                </article>
            </a>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/2.jpg" alt="">
                <h3>Berserk</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/3.jpg" alt="">
                <h3>Blame</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/4.jpg" alt="">
                <h3>Delicious In Dungeon </h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/5.jpg" alt="">
                <h3>Fire Force</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/6.jpg" alt="">
                <h3>Frieren: Beyond Journey's End</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/7.jpg" alt="">
                <h3>Homunculus</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/8.jpg" alt="">
                <h3>Land Of The Lustrous</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/9.jpg" alt="">
                <h3>One Piece</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/10.jpg" alt="">
                <h3>Oshi No Ko</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/11.jpg" alt="">
                <h3>To Your Eternity</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/12.jpg" alt="">
                <h3>Tokyo Ghoul</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/13.jpg" alt="">
                <h3>Vagabond</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/14.jpg" alt="">
                <h3>Vinland Saga</h3>
            </article>

            <article class="card">
                <img src="/TMO-rebirth/public/images/mangas/15.jpg" alt="">
                <h3>Witch Hat Atelier</h3>
            </article>
           
        </div>

        <p class="no-results" id="noResults">No se encontraron mangas.</p>
    </section>
</main>

</body>
</html>
