<?php

require_once "app/controllers/BaseController.php";
require_once "app/repositories/PedidoRepository.php";

class PedidoController extends BaseController {

    private $repo;

    public function __construct(){
        $this->repo = new PedidoRepository();
    }

    public function listar(){

        $this->validarSesion();

        $totalPedidos = $this->repo->contar();

        $content = "views/admin/dashboard.php";
        require_once "views/admin/layout.php";
    }

    public function guardar(){

        $this->validarSesion();

        $usuario = $_SESSION['id'];
        $observaciones = $_POST['observaciones'] ?? '';

        $this->repo->crear($usuario, $observaciones);

        header("Location: " . BASE_URL . "index.php?controller=pedido&action=crearVista");
    }

    public function verPedidos(){

        $this->validarSesion();

        $pedidos = $this->repo->obtenerTodos();

        $content = "views/admin/pedidos.php";
        require_once "views/admin/layout.php";
    }
}