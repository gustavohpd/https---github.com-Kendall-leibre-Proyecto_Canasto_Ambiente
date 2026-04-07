<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
</head>

<body>

<div class="topbar">
    <h2>Editar Producto</h2>
</div>

<div class="contenido">
    <div class="form-container">

        <form id="formProducto"
              action="<?= BASE_URL ?>index.php?controller=producto&action=actualizar"
              method="POST">

            <input type="hidden" name="id" value="<?= $producto->getId() ?>">

            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" id="nombre"
                       value="<?= $producto->getNombre() ?>"
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="descripcion"
                          class="form-control"><?= $producto->getDescripcion() ?></textarea>
            </div>

            <div class="form-group">
                <label>Precio</label>
                <input type="number" name="precio" id="precio"
                       value="<?= $producto->getPrecio() ?>"
                       class="form-control">
            </div>

            <div class="form-group">
                <label>Categoría</label>
                <select name="categoria" id="categoria" class="form-control">

                    <?php foreach($categorias as $cat): ?>
                        <option value="<?= $cat->ID_CATEGORIA ?>"
                            <?= $cat->ID_CATEGORIA == $producto->getIdCategoria() ? 'selected' : '' ?>>
                            <?= $cat->NOMBRE_CATEGORIA ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button class="btn-primary">Actualizar Producto</button>

        </form>

    </div>
</div>

</body>
</html>