<!DOCTYPE html>
<html>
<head>
    <title>Crear Producto</title>
</head>

<body>

<div class="topbar">
    <h2>Agregar Producto</h2>
</div>

<div class="contenido">
    <div class="form-container">

        <form id="formProducto"
              action="<?= BASE_URL ?>index.php?controller=producto&action=guardar"
              method="POST"
              enctype="multipart/form-data">

            <div class="form-group">
                <label>Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control">
            </div>

            <div class="form-group">
                <label>Descripción</label>
                <textarea name="descripcion" id="descripcion" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <label>Precio</label>
                <input type="number" name="precio" id="precio" class="form-control">
            </div>

            <div class="form-group">
                <label>Categoría</label>
                <select id="categoria" name="categoria" class="form-control">
                    <option value="">Seleccione categoría</option>
                    <?php foreach($categorias as $cat): ?>
                        <option value="<?= $cat->ID_CATEGORIA ?>">
                            <?= $cat->NOMBRE_CATEGORIA ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Imagen</label>
                <input type="file" name="imagen" id="imagen" class="form-control" required>
            </div>

            <button class="btn-primary">Guardar Producto</button>

        </form>

    </div>
</div>

</body>
</html>