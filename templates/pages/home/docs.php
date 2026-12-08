<?php


?>
<header class="page-head">
    <div>
        <h1 class="page-head__title">Documentación</h1>
        <p class="page-head__lead">Usa Data Forge para organizar la estructura y los registros de tus bases MySQL.</p>
    </div>
</header>

<div class="stack">
    <section class="panel">
        <div class="panel__head"><h2 class="section-title">Primeros pasos</h2></div>
        <div class="panel__body stack">
            <ol class="stack stack--tight">
                <li>Crea una cuenta y elige una paleta. Puedes cambiarla después desde tu perfil.</li>
                <li>Abre Bases de datos y crea un esquema. El nombre admite letras, números y guion bajo.</li>
                <li>Crea una tabla. El constructor agrega una clave primaria y permite configurar el resto de columnas.</li>
                <li>Abre la tabla para buscar, completar y exportar registros.</li>
            </ol>
        </div>
    </section>

    <section class="panel">
        <div class="panel__head"><h2 class="section-title">Consola SQL y exportación</h2></div>
        <div class="panel__body stack">
            <p>Selecciona una base propia y ejecuta una consulta de lectura. La consola admite <code>SELECT</code>, consultas con <code>WITH</code> y comandos para describir tablas como <code>SHOW TABLES</code>. Puedes cargar una consulta reciente en el editor para modificarla.</p>
            <p>Descarga un CSV desde la vista de registros o un volcado SQL desde el detalle de la base. El volcado conserva la estructura y los datos.</p>
        </div>
    </section>

    <section class="panel">
        <div class="panel__head"><h2 class="section-title">Administrar una instalación</h2></div>
        <div class="panel__body stack">
            <p>Data Forge separa la conexión de gestión de la conexión de lectura usada por la consola. La administración de una instalación incluye respaldar MySQL, proteger las credenciales y habilitar HTTPS cuando se expone la aplicación.</p>
            <p><a href="https://github.com/JuanCarlosBarronLopez/DataForge#puesta-en-marcha">Instalación y configuración</a> · <a href="https://github.com/JuanCarlosBarronLopez/DataForge/blob/main/SECURITY.md">Política de seguridad</a></p>
        </div>
    </section>
</div>
