<!-- Plantilla de pagina que carga la cabecera y el pie del tercer diseno. -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?? 'Appletito' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= url ?>css/header.css?v=<?php echo time() ?>">
    <link rel="stylesheet" href="<?= url ?>css/footer.css">
    <link rel="icon" type="image/svg+xml" href="<?= url ?>iconos/LogoClaro.svg">

    <!-- Cada controlador puede anadir estilos propios sin cambiar esta plantilla. -->
    <?php if (isset($css)) : ?>
        <link rel="stylesheet" href="<?= url ?>css/<?= $css ?>">
    <?php endif; ?>
</head>

<body>
    <?php
        include __DIR__ . '/header3.php';
    ?>

    <?php include_once $view; ?>

    <?php
        include __DIR__ . '/footer.php';
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Publica resultados de PHP al script de pagina y despues carga ese script. -->
    <?php if (isset($js)) : ?>
        <script>
            const loginCorrecto = <?= json_encode($loginCorrecto ?? null) ?>;
            const registroCorrecto = <?= json_encode($registroCorrecto ?? null) ?>;
            const mensajeJS = <?= json_encode($mensajeJS ?? null) ?>;
            const compraCorrecta = <?= json_encode($compraCorrecta ?? false) ?>;
            const pedidoIdConfirmado = <?= json_encode($pedidoID ?? null) ?>;
        </script>
        <script src="<?= url ?>js/<?= $js ?>"></script>
    <?php endif; ?>
</body>
</html>