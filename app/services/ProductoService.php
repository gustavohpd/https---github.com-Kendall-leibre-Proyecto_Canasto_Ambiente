<?php

require_once "app/repositories/ProductoRepository.php";
require_once "app/models/Producto.php";
require_once "app/repositories/CategoriaRepository.php";
class ProductoService {

    private $repository;

    public function __construct() {
        $this->repository = new ProductoRepository();
    }

    public function obtenerTodos() {
        return $this->repository->obtenerTodos();
    }

    public function obtenerPorId($id) {
        return $this->repository->obtenerPorId($id);
    }
    public function obtenerCategorias() {
    $repo = new CategoriaRepository();
    return $repo->obtenerTodas();
}

    public function guardar($data) {

        if(empty($data['nombre'])) {
            throw new Exception("El nombre es obligatorio");
        }

        if($data['precio'] <= 0) {
            throw new Exception("Precio inválido");
        }

        if(empty($data['categoria'])) {
            throw new Exception("Debe seleccionar categoría");
        }

        $rutaImagen = "";

        if(isset($_FILES['imagen']) && $_FILES['imagen']['name'] != "") {

            $nombreImagen = time() . "_" . $_FILES['imagen']['name'];
            $rutaDestino = __DIR__ . "/../../public/img/productos/" . $nombreImagen;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino);

            $rutaImagen = $rutaDestino;
        }

        $producto = new Producto(
            null,
            $data['nombre'],
            $data['descripcion'],
            $data['precio'],
            $data['categoria'],
            $rutaImagen,
            1
        );

        return $this->repository->guardar($producto);
    }

    public function actualizar($id, $data) {

        $producto = $this->repository->obtenerPorId($id);

        if(!$producto){
            throw new Exception("Producto no encontrado");
        }

        $producto->setNombre($data['nombre']);
        $producto->setDescripcion($data['descripcion']);
        $producto->setPrecio($data['precio']);
        $producto->setIdCategoria($data['categoria']);

        return $this->repository->actualizar($producto);
    }

    public function eliminar($id) {
        return $this->repository->eliminar($id);
    }
}