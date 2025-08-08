<?php
require_once '../app/config/config.php';

$p = $_GET['p'] ?? 'home';

switch ($p) {
    case 'editais':
        require_once '../app/controllers/EditaisController.php';
        $controller = new EditaisController();
        $action = $_GET['action'] ?? 'index';
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            echo "Ação inválida.";
        }
        break;

    case 'conteudos':  // <- ESTE BLOCO É FUNDAMENTAL
        require_once '../app/controllers/ConteudosController.php';
        $controller = new ConteudosController();
        $action = $_GET['action'] ?? 'index';
        if (method_exists($controller, $action)) {
            $controller->$action();
        } else {
            echo "Ação inválida.";
        }
        break;

    default:
        require_once '../app/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;

    case 'sobre':
    require_once '../app/controllers/SobreController.php';
    $controller = new SobreController();
    $controller->index();
    break;

    case 'importar':
    require_once '../app/controllers/ImportarController.php';
    $controller = new ImportarController();
    $action = $_GET['action'] ?? 'index';
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        echo "Ação inválida.";
    }
    break;


}
