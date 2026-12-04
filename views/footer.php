<!-- Pie de pagina compartido por los distintos disenos principales. -->
<footer class="site-footer">
    <div class="footer-container mx-auto">
        <div class="footer-brand d-flex align-items-center gap-2 mb-3">
            <img src="<?= url ?>iconos/LogoOscuro.svg" alt="" width="35" height="35" class="object-fit-contain">
            <span>Appletito</span>
        </div>

        <p class="footer-description mb-4">
            Descubre nuestra carta, disfruta de nuestros platos
            y encuentra tu próximo favorito.
        </p>

        <div class="footer-divider"></div>
        <div class="row g-4 footer-links">
            <div class="col-6 col-md-3">
                <h6 class="mb-3">Explorar</h6>
                <ul class="list-unstyled p-0 m-0">
                    <li class="mb-2"><a class="text-decoration-none" href="<?= url ?>index.php?controller=productos">Carta de la casa</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3">
                <h6 class="mb-3">Appletito</h6>
                <ul class="list-unstyled p-0 m-0">
                    <li class="mb-2"><a class="text-decoration-none" href="<?= url ?>index.php?controller=home">Restaurante</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3">
                <h6 class="mb-3">Ayuda</h6>
                <ul class="list-unstyled p-0 m-0">
                    <li class="mb-2"><a class="text-decoration-none" href="<?= url ?>index.php?controller=informacion&amp;action=soporte">Soporte</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3">
                <h6 class="mb-3">Información legal</h6>
                <ul class="list-unstyled p-0 m-0">
                    <li class="mb-2"><a class="text-decoration-none" href="<?= url ?>index.php?controller=informacion&amp;action=privacidad">Política de privacidad</a></li>
                </ul>
            </div>

        </div>

        <div class="footer-divider"></div>
        <div class="footer-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center flex-wrap gap-3">
            <p class="m-0">
                Copyright © 2026 Appletito · Proyecto académico.
                Reservados todos los derechos.
            </p>

            <div class="footer-legal d-flex flex-wrap gap-2 align-items-center">
                <a class="text-decoration-none" href="<?= url ?>index.php?controller=informacion&amp;action=privacidad">Privacidad</a>
                <span>|</span>
                <a class="text-decoration-none" href="<?= url ?>index.php?controller=informacion&amp;action=cookies">Cookies</a>
                <span>|</span>
                <a class="text-decoration-none" href="<?= url ?>index.php?controller=informacion&amp;action=legal">Avisos legales</a>
                <span>|</span>
                <a class="text-decoration-none" href="<?= url ?>index.php?controller=informacion&amp;action=terminos">Términos y condiciones</a>
            </div>
        </div>
    </div>
</footer>