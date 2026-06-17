<?php
// controllers/ProductoController.php

class ProductoController {

    // Método para listar (Este está perfecto, no necesita cambios)
    static public function ctrListarProductos() {
        return Producto::listar();
    }

    // Procesar la creación (Ajustado a tus columnas reales)
    public function ctrCrearProducto() {
        if (isset($_POST["nuevoCodigoBarras"])) {
            
            $cat_id = $_POST["nuevaCategoria"];
            $mod_id = $_POST["nuevoModelo"];
            $cod_barras = $_POST["nuevoCodigoBarras"];
            $color = $_POST["nuevoColor"];
            $p_costo = $_POST["nuevoPrecioCosto"];
            $p_venta = $_POST["nuevoPrecioVenta"];
            $stock = $_POST["nuevoStock"];

            // Llama al modelo con los 7 parámetros correctos
            $respuesta = Producto::registrar($cat_id, $mod_id, $cod_barras, $color, $p_costo, $p_venta, $stock);

            if ($respuesta == "ok") {
                echo '<script>
                    alert("¡Producto registrado exitosamente!");
                    window.location = "index.php?url=productos";
                </script>';
            }
        }
    }

    // Procesar la eliminación
    public function ctrEliminarProducto() {
        if (isset($_GET["idEliminar"])) {
            $id = $_GET["idEliminar"];
            $respuesta = Producto::eliminar($id);

            if ($respuesta == "ok") {
                echo '<script>
                    alert("¡Producto eliminado!");
                    window.location = "index.php?url=productos";
                </script>';
            }
        }
    }
}