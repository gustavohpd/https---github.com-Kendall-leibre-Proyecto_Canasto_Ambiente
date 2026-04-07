<?php

require_once "config/database.php";
require_once "app/models/Producto.php";
class ProductoRepository {

    private $db;

    public function __construct(){
        $this->db = Database::connect();
    }

    public function obtenerTodos(){
        $sql = "SELECT * FROM CANASTO_PRODUCTOS_TB WHERE ID_ESTADO = 1";
        return $this->db->query($sql);
    }

    public function obtenerCategorias(){
        $sql = "SELECT * FROM CANASTO_CATEGORIAS_MENU_TB WHERE ID_ESTADO = 1";
        return $this->db->query($sql);
    }

    public function guardar($producto) {

    $sql = "INSERT INTO CANASTO_PRODUCTOS_TB 
    (NOMBRE, DESCRIPCION, PRECIO, ID_CATEGORIA, IMAGEN_RUTA, ID_ESTADO)
    VALUES (
        '{$producto->getNombre()}',
        '{$producto->getDescripcion()}',
        {$producto->getPrecio()},
        {$producto->getIdCategoria()},
        '{$producto->getImagen()}',
        1
    )";

    return $this->db->query($sql);
}

    public function obtenerPorId($id){

    $sql = "SELECT * FROM CANASTO_PRODUCTOS_TB WHERE ID_PRODUCTO = $id";
    $result = $this->db->query($sql);

    if($result && $result->num_rows == 1){

        $data = $result->fetch_object();

        $producto = new Producto(
            $data->ID_PRODUCTO,
            $data->NOMBRE,
            $data->DESCRIPCION,
            $data->PRECIO,
            $data->ID_CATEGORIA,
            $data->IMAGEN_RUTA,
            $data->ID_ESTADO
        );

        return $producto;
    }

    return null;
}

    public function actualizar($producto){

    $sql = "UPDATE CANASTO_PRODUCTOS_TB SET
        NOMBRE = '{$producto->getNombre()}',
        DESCRIPCION = '{$producto->getDescripcion()}',
        PRECIO = {$producto->getPrecio()},
        ID_CATEGORIA = {$producto->getIdCategoria()}
        WHERE ID_PRODUCTO = {$producto->getId()}";

    return $this->db->query($sql);
}

    public function eliminar($id){
        $sql = "UPDATE CANASTO_PRODUCTOS_TB SET ID_ESTADO = 2 WHERE ID_PRODUCTO = $id";
        return $this->db->query($sql);
    }
}