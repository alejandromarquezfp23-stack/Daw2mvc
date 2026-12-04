<?php
    // Variante de cabecera utilizada por las paginas con el tercer diseno.
    $cantidadCarrito = 0;
    foreach ($_SESSION['carrito'] ?? [] as $item) {
        // El indicador del icono muestra unidades, no el numero de lineas distintas.
        $cantidadCarrito += (int) ($item['cantidad'] ?? 0);
    }
?>

<header class="header-apple header-detail">
    <nav class="navbar navbar-expand-md custom-navbar">
        <div class="container-fluid max-w-apple">
            
            <a class="navbar-brand me-0" href="<?= url ?>index.php?controller=home">
                <img src="<?= url ?>iconos/LogoOscuro.svg" alt="Appletito" width="25" height="25" class="object-fit-contain d-block">
            </a>

            <button class="navbar-toggler shadow-none border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNavegacion" aria-controls="menuNavegacion" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuNavegacion">
                <ul class="navbar-nav mx-auto mb-2 mb-md-0 text-center gap-md-4">
                    <li class="nav-item"><a class="nav-link text-dark" href="<?= url ?>index.php?controller=home">Restaurante</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="<?= url ?>index.php?controller=productos">Carta de la casa</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="<?= url ?>index.php?controller=informacion&amp;action=soporte">Soporte</a></li>
                </ul>

                <div class="d-flex justify-content-center align-items-center gap-4 py-2 py-md-0">
                    <a href="<?= url ?>index.php?controller=usuario&action=show" class="icono-link">
                        <img src="<?= url ?>iconos/UsuarioNegro.svg" alt="Iniciar sesión" width="20" height="20" class="object-fit-contain">
                    </a>
                    <a href="<?= url ?>index.php?controller=carrito" class="icono-link position-relative">
                        <img src="<?= url ?>iconos/BolsaClara.svg" alt="Carrito de compra" width="20" height="20" class="object-fit-contain">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-primary">
                            <?= $cantidadCarrito ?>
                        </span>
                    </a>
                </div>
            </div>

        </div>
    </nav>
</header>

<div class="barra-promocion barra-promocion-detail text-center py-3 px-3">
    <p class="m-0 mx-auto">Oportunidad para llevarte una tarjeta de regalo de nuestro restaurante de hasta 120€, por tener menos de 25 años y ser estudiante. Hasta el 22/11.</p>
</div>