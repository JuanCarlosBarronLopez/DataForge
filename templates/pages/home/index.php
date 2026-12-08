<?php

use DataForge\Support\Url;

?>
<section class="brand-hero" aria-labelledby="intro">
    <div class="brand-hero__copy">
        <p class="editorial-label">Consola MySQL</p>
        <h1 id="intro">Tu base de datos, <em>a la vista.</em></h1>
        <p class="brand-hero__lead">Diseña tablas, edita registros y ejecuta consultas SQL desde un espacio de trabajo que organiza tus bases por cuenta.</p>
        <div class="hero__actions">
            <a class="btn btn--primary" href="<?= Url::register() ?>">Crear cuenta</a>
            <a class="btn btn--secondary" href="<?= Url::login() ?>">Iniciar sesión</a>
        </div>
    </div>

    <figure class="schema-preview">
        <figcaption class="schema-preview__caption">
            <span><i class="nav-icon nav-icon--database" aria-hidden="true"></i> inventario</span>
            <span>Ejemplo de estructura</span>
        </figcaption>
        <div class="schema-preview__body">
            <div class="schema-preview__heading">
                <div><p class="editorial-label">Tabla</p><h2>productos</h2></div>
                <span class="schema-preview__summary">4 columnas</span>
            </div>
            <table class="schema-table">
                <thead><tr><th scope="col">Columna</th><th scope="col">Tipo</th><th scope="col">Nulo</th></tr></thead>
                <tbody>
                    <tr><th scope="row">id <span class="schema-key">PK</span></th><td>BIGINT</td><td>No</td></tr>
                    <tr><th scope="row">nombre</th><td>VARCHAR(80)</td><td>No</td></tr>
                    <tr><th scope="row">existencias</th><td>INT</td><td>No</td></tr>
                    <tr><th scope="row">actualizado</th><td>DATETIME</td><td>Sí</td></tr>
                </tbody>
            </table>
        </div>
    </figure>
</section>

<section class="workflow" aria-labelledby="workflow-title">
    <h2 id="workflow-title">Del esquema a los datos</h2>
    <div class="workflow__grid">
        <article>
            <i class="nav-icon nav-icon--database" aria-hidden="true"></i>
            <h3>Diseña la estructura</h3>
            <p>Crea tablas y define sus columnas, tipos y restricciones desde el navegador.</p>
        </article>
        <article>
            <i class="nav-icon nav-icon--grid" aria-hidden="true"></i>
            <h3>Trabaja con registros</h3>
            <p>Busca, ordena y edita filas. Descarga una tabla en CSV o guarda un volcado SQL de tu base.</p>
        </article>
        <article>
            <i class="nav-icon nav-icon--code" aria-hidden="true"></i>
            <h3>Consulta con SQL</h3>
            <p>Ejecuta consultas de lectura sobre una base propia y reutiliza las consultas recientes.</p>
        </article>
    </div>
</section>
