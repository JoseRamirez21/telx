<?php
// models/Producto.php
require_once "config/conexion.php";

class Producto {

    // 🟢 C: CREAR / REGISTRAR ACCESORIO
    static public function registrar($codigo, $descripcion, $marca, $compatibilidad, $precio, $stock) {
        try {
            $stmt = Conexion::conectar()->prepare("INSERT INTO productos (codigo, descripcion, marca, compatibilidad, precio_venta, stock) VALUES (:codigo, :descripcion, :marca, :compatibilidad, :precio, :stock)");
            
            // OJO: En PDO es bindValue (con V mayúscula) o bindParam (con P mayúscula). Nunca bind_param.
            $stmt->bindValue(":codigo", $codigo, PDO::PARAM_STR);
            $stmt->bindValue(":descripcion", $descripcion, PDO::PARAM_STR);
            $stmt->bindValue(":marca", $marca, PDO::PARAM_STR);
            $stmt->bindValue(":compatibilidad", $compatibilidad, PDO::PARAM_STR);
            $stmt->bindValue(":precio", $precio, PDO::PARAM_STR);
            $stmt->bindValue(":stock", $stock, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }

        } catch (PDOException $e) {
            return "Error en BD: " . $e->getMessage();
        } finally {
            $stmt = null;
        }
    }

    // 🟢 R: LEER / LISTAR PRODUCTOS
    static public function listar($columna = null, $valor = null) {
        try {
            if ($columna != null) {
                $stmt = Conexion::conectar()->prepare("SELECT * FROM productos WHERE $columna = :valor");
                $stmt->bindValue(":valor", $valor, PDO::PARAM_STR);
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $stmt = Conexion::conectar()->prepare("SELECT * FROM productos ORDER BY id DESC");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            return [];
        } finally {
            $stmt = null;
        }
    }

    // 🟢 U: ACTUALIZAR / EDITAR PRODUCTO
    static public function actualizar($id, $descripcion, $marca, $compatibilidad, $precio, $stock) {
        try {
            $stmt = Conexion::conectar()->prepare("UPDATE productos SET descripcion = :descripcion, marca = :marca, compatibilidad = :compatibilidad, precio_venta = :precio, stock = :stock WHERE id = :id");
            
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->bindValue(":descripcion", $descripcion, PDO::PARAM_STR);
            $stmt->bindValue(":marca", $marca, PDO::PARAM_STR);
            $stmt->bindValue(":compatibilidad", $compatibilidad, PDO::PARAM_STR);
            $stmt->bindValue(":precio", $precio, PDO::PARAM_STR);
            $stmt->bindValue(":stock", $stock, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }

        } catch (PDOException $e) {
            return "Error en BD: " . $e->getMessage();
        } finally {
            $stmt = null;
        }
    }

    // 🟢 D: ELIMINAR ACCESORIO
    static public function eliminar($id) {
        try {
            $stmt = Conexion::conectar()->prepare("DELETE FROM productos WHERE id = :id");
            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
        } catch (PDOException $e) {
            return "Error en BD: " . $e->getMessage();
        } finally {
            $stmt = null;
        }
    }
}