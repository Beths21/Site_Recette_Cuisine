<?php
//pour demarrer une session 
session_start();

// Development helper: show PHP errors in browser (remove or guard in production)
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Charger l'autoload si composer a été installé (sécurise l'ancien flux sans vendor)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Load project configuration (safe to include even if autoload isn't present)
if (file_exists(__DIR__ . '/../app/config.php')) {
    require_once __DIR__ . '/../app/config.php';
}

// Defer controller instantiation until we know Router isn't used.
// If Composer autoload isn't present, ensure BaseController + controller files are included before instantiation to avoid class-not-found errors.

// Use Router to dispatch actions to namespaced controllers and methods
if (file_exists(__DIR__ . '/../app/Router.php')) {
    require_once __DIR__ . '/../app/Router.php';

    // If Router needs autoloaded classes and they aren't present, include controllers as fallback
    if (!class_exists(\App\Controllers\RecetteController::class)) {
        if (file_exists(__DIR__ . '/../app/Controllers/BaseController.php')) {
            require_once __DIR__ . '/../app/Controllers/BaseController.php';
        }
        if (file_exists(__DIR__ . '/../app/Controllers/RecetteController.php')) {
            require_once __DIR__ . '/../app/Controllers/RecetteController.php';
        }
    }

    $router = new \App\Router();
    $router->dispatch();
    return;
}

// Fallback to previous switch-based behavior if Router not available
// Ensure base controller and controller are available for the switch fallback
if (!class_exists(\App\Controllers\BaseController::class) && file_exists(__DIR__ . '/../app/Controllers/BaseController.php')) {
    require_once __DIR__ . '/../app/Controllers/BaseController.php';
}
if (!class_exists(\App\Controllers\RecetteController::class) && file_exists(__DIR__ . '/../app/Controllers/RecetteController.php')) {
    require_once __DIR__ . '/../app/Controllers/RecetteController.php';
}

$controller = new \App\Controllers\RecetteController();
$action = $_GET['action'] ?? 'index';

//Selon la valeur de $action, on appelle une méthode différente du contrôleur
switch ($action) {
    case 'index':
        $controller->index();
        break;

    case 'detail':
        $id = $_GET['id'] ?? null;
        $controller->detail($id);
        break;

    case 'categorie':
        $type = $_GET['type'] ?? '';
        $controller->categorie($type);
        break;

    case 'login':
        $controller->login();
        break;

    case 'register':
        $controller->register();
        break;

    case 'profile':
        $controller->profile();
        break;

    case 'logout':
        $controller->logout();
        break;
    
    case 'favorites':
        $controller->favorites();
        break;

    case 'togglefavorite':
        $controller->toggleFavorite();
        break;
        
    default:
        http_response_code(404);
        echo "404 - Page introuvable";
        break;
}
