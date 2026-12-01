<?php
// Calcula la URL base de la aplicacion a partir de la ruta desde la que se ejecuta.
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$applicationPath = rtrim(str_replace('\\', '/', dirname($scriptPath)), '/');
// Estas constantes permiten que las rutas funcionen aunque el proyecto este en una subcarpeta.
define("url", ($applicationPath === '' ? '' : $applicationPath) . '/');
define("default_controller", "home");
define("default_action", "index");
