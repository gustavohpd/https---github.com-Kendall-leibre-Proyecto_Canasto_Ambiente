function initValidacionProducto() {

    const form = document.getElementById("formProducto");

    if (!form) return;

    form.addEventListener("submit", function (e) {

        let nombre = document.getElementById("nombre").value.trim();
        let precio = document.getElementById("precio").value;
        let categoria = document.getElementById("categoria").value;
        let imagenInput = document.getElementById("imagen");

        let errores = [];

        if (nombre === "") {
            errores.push("Ingrese el nombre del producto");
        }

        if (precio === "" || parseFloat(precio) <= 0) {
            errores.push("Ingrese un precio válido");
        }

        if (categoria === "") {
            errores.push("Seleccione una categoría");
        }

        if (imagenInput && imagenInput.hasAttribute("required") && imagenInput.value === "") {
            errores.push("Seleccione una imagen");
        }

        if (errores.length > 0) {
            e.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'Campos incompletos',
                html: errores.join("<br>"),
                confirmButtonColor: '#4f46e5'
            });

            return false;
        }

        Swal.fire({
            icon: 'success',
            title: 'Guardando producto...',
            text: 'Espere un momento',
            showConfirmButton: false,
            timer: 1200
        });

    });
}

function confirmarEliminar(id) {

    Swal.fire({
        title: '¿Eliminar producto?',
        text: "Esta acción no se puede deshacer",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e63946',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {

        if (result.isConfirmed) {
            window.location = "index.php?controller=producto&action=eliminar&id=" + id + "&msg=eliminado";
        }

    });
}

function initMensajes() {

    const params = new URLSearchParams(window.location.search);
    const msg = params.get("msg");

    if (!msg) return;

    let config = {};

    if (msg === "creado") {
        config = {
            icon: 'success',
            title: 'Producto creado',
            text: 'Se guardó correctamente'
        };
    }

    if (msg === "actualizado") {
        config = {
            icon: 'success',
            title: 'Producto actualizado',
            text: 'Cambios guardados'
        };
    }

    if (msg === "eliminado") {
        config = {
            icon: 'success',
            title: 'Producto eliminado'
        };
    }

    Swal.fire(config);

    window.history.replaceState({}, document.title, window.location.pathname + "?controller=producto&action=index");
}





function initFiltroProductos() {

    const buscador = document.getElementById("buscador");
    const filtro = document.getElementById("filtroCategoria");
    const productos = document.querySelectorAll(".producto-item");

    if (!buscador || !filtro || productos.length === 0) return;

    function filtrar() {

        let texto = buscador.value.toLowerCase().trim();
        let categoria = filtro.value;

        productos.forEach(p => {

            let nombre = (p.dataset.nombre || "").toLowerCase();
            let cat = p.dataset.categoria;

            let okNombre = nombre.includes(texto);
            let okCategoria = (categoria === "" || categoria === cat);

            if (okNombre && okCategoria) {
                p.style.display = "block";
            } else {
                p.style.display = "none";
            }

        });
    }


    buscador.addEventListener("input", filtrar);

    filtro.addEventListener("change", filtrar);
}


document.addEventListener("DOMContentLoaded", function () {
    initValidacionProducto();
    initMensajes();
    initFiltroProductos();
});