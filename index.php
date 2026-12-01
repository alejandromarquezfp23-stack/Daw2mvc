<?php
// Punto de entrada: resuelve la ruta solicitada y delega la respuesta al controlador.
include_once("config/parameters.php");

require_once __DIR__ . '/models/usuarios.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Renderiza una vista de error y detiene el enrutamiento.
function showError($code, $message)
{
    http_response_code($code);
    $errorCode = $code;
    $errorMessage = $message;
    $view = "views/error.php";
    include_once "views/mainError.php";
    exit;
}

if (!isset($_GET['controller'])) {
    header("Location: " . url . "index.php?controller=" . default_controller);
    exit;
}

// El parametro controller determina que archivo y clase se cargan.
$controllerParam = $_GET['controller'];
$nombre_controller = $controllerParam . "Controller";
$controllerFile = "controllers/" . $nombre_controller . ".php";

if (!file_exists($controllerFile)) {
    showError(404, "No existe el controller " . $nombre_controller);
}

include_once $controllerFile;

if (!class_exists($nombre_controller)) {
    showError(500, "El fichero existe pero no contiene la clase " . $nombre_controller);
}

$controller = new $nombre_controller();

// Si no llega una accion en la URL, se utiliza la accion predeterminada.
$action = default_action;
if (isset($_GET['action']) && $_GET['action'] !== '') {
    $action = $_GET['action'];
}

if (!is_callable([$controller, $action])) {
    showError(404, "No existe la action \"" . $action . "\" en " . $nombre_controller);
}

if($action === 'api') {
    header('Content-Type: application/json; charset=uft-8');
}

$controller->$action();