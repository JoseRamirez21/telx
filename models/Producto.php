<?php
// models/Producto.php

if (!class_exists('Producto')) {

    require_once "config/conexion.php";

    class Producto {

        // --- MÉTODO PARA LISTAR (CORREGIDO CON JOIN) ---
        static public function listar() {
            try {
                // Usamos LEFT JOIN para evitar problemas si algún producto no tiene categoría/modelo
                $stmt = Conexion::conectar()->prepare("
                    SELECT p.*, c.nombre AS categoria, m.nombre AS modelo 
                    FROM productos p 
                    LEFT JOIN categorias c ON p.categoria_id = c.id
                    LEFT JOIN modelos m ON p.modelo_id = m.id
                    ORDER BY p.id DESC
                ");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return [];
            }
        }

        // --- MÉTODO PARA REGISTRAR ---
        static public function registrar(
            int $categoria_id, 
            int $modelo_id, 
            string $codigo_barras, 
            string $color, 
            float $precio_costo, 
            float $precio_venta, 
            int $stock_actual
        ) {
            try {
                $stmt = Conexion::conectar()->prepare("INSERT INTO productos 
                (categoria_id, modelo_id, codigo_barras, color, precio_costo, precio_venta, stock_actual) 
                VALUES (:cat, :mod, :cod, :col, :costo, :venta, :stock)");
                
                $stmt->bindValue(":cat", $categoria_id, PDO::PARAM_INT);
                $stmt->bindValue(":mod", $modelo_id, PDO::PARAM_INT);
                $stmt->bindValue(":cod", $codigo_barras, PDO::PARAM_STR);
                $stmt->bindValue(":col", $color, PDO::PARAM_STR);
                $stmt->bindValue(":costo", $precio_costo, PDO::PARAM_STR);
                $stmt->bindValue(":venta", $precio_venta, PDO::PARAM_STR);
                $stmt->bindValue(":stock", $stock_actual, PDO::PARAM_INT);

                return $stmt->execute() ? "ok" : "error";
            } catch (PDOException $e) {
                return "Error en BD: " . $e->getMessage();
            }
        }
    }
}
?>