<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controller\MainController;

$controller = new MainController();
$controller->home();
//enrutamiento 

$action = $_GET['action'] ?? 'home';

if ($action === 'home') {
    $controller->home();
} elseif ($action === 'form') {
    $controller->showEmployeeForm();
} elseif ($action === 'submit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->handEmployeeSubmit($_POST, $_FILES);
} else {
    // Por si no se encuentra la page
    http_response_code(404);
    echo "Página no encontrada";
}
