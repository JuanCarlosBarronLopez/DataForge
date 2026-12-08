<?php

use DataForge\Support\Theme;
use DataForge\Support\Url;

$theme    = Theme::tryFromName((string) ($currentUser['theme'] ?? 'neutral')) ?? Theme::Neutral;
$mode     = $currentUser['color_mode']                                        ?? ($_COOKIE['df_mode'] ?? 'light');
$mode     = $mode === 'dark' ? 'dark' : 'light';
$path     = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$active   = static fn(string $target): bool => $path === $target || str_starts_with($path, $target.'/');
$sections = [
    ['Panel', Url::dashboard(), 'grid'],
    ['Bases de datos', Url::databases(), 'database'],
    ['Consola SQL', Url::query(), 'code'],
    ['Actividad', Url::activity(), 'activity'],
    ['Mi perfil', Url::profile(), 'user'],
    ['Documentación', Url::docs(), 'book'],
];
?>
<!DOCTYPE html>
<html lang="es" data-theme="<?= e($theme->value) ?>" data-mode="<?= e($mode) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="description" content="Data Forge, consola web de OMNARA S.A.S. para diseñar, consultar y administrar bases MySQL.">
    <title><?= e($pageTitle === '' ? $appName : $pageTitle.' · '.$appName) ?></title>
    <link rel="stylesheet" href="/assets/css/themes.css?v=5">
    <link rel="stylesheet" href="/assets/css/app.css?v=5">
    <link rel="stylesheet" href="/assets/css/data-forge.css?v=5">
    <link rel="icon" type="image/png" href="/assets/brand/data-forge.png">
</head>
<body class="<?= $currentUser === null ? 'public-shell' : 'work-shell' ?>">
<a class="skip-link" href="#contenido">Saltar al contenido</a>
<header class="app-header">
    <div class="app-header__inner">
        <a class="brand" href="<?= Url::home() ?>">
            <img class="brand__mark" src="/assets/brand/data-forge.png" width="40" height="40" alt="">
            <span class="brand__name"><?= e($appName) ?></span>
        </a>
        <button type="button" class="nav-toggle" id="navToggle" aria-label="Abrir menú de navegación"
                aria-expanded="false" aria-controls="appNav">
            <span class="nav-toggle__bars" aria-hidden="true"></span>
        </button>
        <nav class="app-nav" id="appNav" aria-label="Navegación principal">
            <?php if ($currentUser !== null): ?>
                <p class="nav-caption">Espacio de trabajo</p>
                <ul class="app-nav__list">
                    <?php foreach ($sections as [$label, $link, $icon]): ?>
                        <li>
                            <a class="app-nav__link" href="<?= e($link) ?>" <?= $active($link) ? 'aria-current="page"' : '' ?>>
                                <i class="nav-icon nav-icon--<?= e($icon) ?>" aria-hidden="true"></i><?= e($label) ?>
                            </a>
                        </li>
                    <?php endforeach ?>
                </ul>
                <div class="nav-account">
                    <a class="nav-account__identity" href="<?= Url::profile() ?>">
                        <span class="nav-account__name"><?= e((string) $currentUser['username']) ?></span>
                        <span class="nav-account__label">Mi cuenta</span>
                    </a>
                    <form method="post" action="<?= Url::logout() ?>">
                        <?= $csrf->field('/logout') ?>
                        <button type="submit" class="btn btn--ghost btn--sm">Salir</button>
                    </form>
                </div>
            <?php else: ?>
                <ul class="app-nav__list">
                    <li><a class="app-nav__link" href="<?= Url::docs() ?>" <?= $active(Url::docs()) ? 'aria-current="page"' : '' ?>>Documentación</a></li>
                    <li><a class="app-nav__link" href="<?= Url::login() ?>">Iniciar sesión</a></li>
                    <li><a class="btn btn--primary btn--sm" href="<?= Url::register() ?>">Crear cuenta</a></li>
                </ul>
            <?php endif ?>
        </nav>
    </div>
</header>
<main class="app-main" id="contenido" tabindex="-1">
    <?php require __DIR__.'/../partials/alerts.php' ?>
    <?= $content ?>
</main>
<footer class="app-footer">
    <div class="app-footer__inner">
        <p><?= e($appName) ?> <span class="muted">· <?= e($appCompany) ?></span></p>
        <ul class="app-footer__links">
            <li><a href="<?= Url::docs() ?>">Documentación</a></li>
            <li><a href="<?= Url::about() ?>">Acerca del proyecto</a></li>
            <li><a href="https://github.com/JuanCarlosBarronLopez/DataForge" rel="noopener">Código fuente</a></li>
        </ul>
    </div>
</footer>
<dialog class="decision-dialog" id="confirmAction" aria-labelledby="confirmTitle" aria-describedby="confirmText">
    <form method="dialog">
        <h2 id="confirmTitle" class="section-title">Confirmar eliminación</h2>
        <p id="confirmText"></p>
        <div class="btn-group">
            <button class="btn btn--secondary" value="cancel" autofocus>Cancelar</button>
            <button class="btn btn--danger" value="confirm">Eliminar</button>
        </div>
    </form>
</dialog>
<script src="/assets/js/app.js?v=5" nonce="<?= e(csp_nonce()) ?>" defer></script>
</body>
</html>
