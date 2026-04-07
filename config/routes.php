<?php

$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? 'login';

switch($controller){

    case 'auth':
        require_once "app/controllers/AuthController.php";
        $ctrl = new AuthController();
        break;

    case 'pedido':
    require_once "app/controllers/PedidoController.php";
    $ctrl = new PedidoController();
    break;

    case 'producto':
    require_once "app/controllers/ProductoController.php";
    $ctrl = new ProductoController();
    break;

    default:
        echo "Controlador no existe";
        exit;
}

if(!method_exists($ctrl, $action)){
    require_once "views/errors/404.php";
exit;
}

$ctrl->$action();