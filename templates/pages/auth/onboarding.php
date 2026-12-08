<?php
/**
 * Primer arranque: eleccion de tema.
 *
 * @var string $pageTitle
 * @var array<string, mixed>|null $currentUser
 * @var list<array{type: string, message: string}> $flash
 * @var \DataForge\Security\Csrf $csrf
 * @var list<\DataForge\Support\Theme> $themes
 */

use DataForge\Support\Url;

?>
<div class="stack" style="max-width:52rem;margin-inline:auto">
    <header class="page-head" style="margin-bottom:0">
        <div>
            <h1 class="page-head__title">Configura tu espacio</h1>
            <p class="page-head__lead">
                Elige la paleta con la que quieres trabajar. Podrás cambiarla en cualquier momento desde tu perfil.
            </p>
        </div>
    </header>

    <section class="panel">
        <div class="panel__body">
            <form class="form" method="post" action="<?= Url::onboarding() ?>">
                <?= $csrf->field('/onboarding') ?>

                <fieldset class="form-palette" data-palette-preview>
                    <legend class="field__label">Paleta</legend>
                    <div class="swatch-grid">
                        <?php foreach ($themes as $theme): ?>
                            <label class="swatch" data-theme="<?= e($theme->value) ?>">
                                <input class="swatch__input" type="radio" name="theme" value="<?= e($theme->value) ?>"
                                       <?= $theme->value === 'neutral' ? 'checked' : '' ?>>
                                <span class="swatch__chips" aria-hidden="true">
                                    <span class="swatch__chip swatch__chip--night"></span>
                                    <span class="swatch__chip swatch__chip--day"></span>
                                </span>
                                <span class="swatch__name"><?= e($theme->label()) ?></span>

                            </label>
                        <?php endforeach ?>
                    </div>
                </fieldset>

                <div class="btn-group">
                    <button type="submit" class="btn btn--primary">Guardar y continuar</button>
                    <button class="btn btn--secondary" type="submit" name="use_default" value="1">Usar Bosque y continuar</button>
                </div>
            </form>
        </div>
    </section>
</div>
