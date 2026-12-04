<main class="pagina-informacion py-5">
    <div class="container px-3 px-md-4">
        <header class="informacion-hero mb-4 mb-md-5">
            <span class="informacion-etiqueta">Appletito · Información</span>
            <h1 class="display-5 fw-bold mt-3 mb-3">
                <?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?>
            </h1>
            <p class="fs-5 text-secondary mb-0">
                <?= htmlspecialchars($pagina['introduccion'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </header>

        <div class="informacion-aviso" role="note">
            <strong>Borrador de proyecto académico.</strong>
            Los campos indicados como pendientes deben completarse y revisarse antes de usar Appletito con clientes reales.
        </div>

        <div class="informacion-contenido">
            <?php foreach ($pagina['secciones'] as $seccion) { ?>
                <section class="informacion-seccion">
                    <h2 class="h4 fw-bold mb-3">
                        <?= htmlspecialchars($seccion['titulo'], ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <?php foreach ($seccion['parrafos'] ?? [] as $parrafo) { ?>
                        <p><?= htmlspecialchars($parrafo, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php } ?>

                    <?php if (!empty($seccion['lista'])) { ?>
                        <ul>
                            <?php foreach ($seccion['lista'] as $elemento) { ?>
                                <li><?= htmlspecialchars($elemento, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                </section>
            <?php } ?>
        </div>

        <div class="d-flex justify-content-center mt-4">
            <a class="btn btn-primary rounded-pill px-4"
                href="<?= url ?>index.php?controller=productos"
                onclick="if (document.referrer && new URL(document.referrer).origin === window.location.origin) { window.history.back(); return false; }">
                Volver a la página anterior
            </a>
        </div>
    </div>
</main>
