<?php

use DataForge\Support\Url;

?>
<header class="page-head">
    <div>
        <h1 class="page-head__title">Acerca de <?= e($appName) ?></h1>
        <p class="page-head__lead">Una consola de código abierto para trabajar con MySQL desde el navegador.</p>
    </div>
</header>
<div class="stack">
    <section class="panel">
        <div class="panel__head"><h2 class="section-title">El proyecto</h2></div>
        <div class="panel__body stack">
            <p><?= e($appName) ?> reúne el diseño de tablas, la edición de registros, las consultas y las exportaciones en una interfaz por cuenta. El proyecto nació en la UTSJR, lo mantiene <?= e($appCompany) ?> y se distribuye bajo licencia MIT.</p>
            <p>PHP y PDO atienden las solicitudes. MySQL guarda los datos y la bitácora. La interfaz funciona con HTML, CSS y JavaScript servido desde la aplicación.</p>
            <p><a href="<?= Url::docs() ?>">Guía de uso</a> · <a href="https://github.com/JuanCarlosBarronLopez/DataForge">Código fuente</a></p>
        </div>
    </section>
</div>
