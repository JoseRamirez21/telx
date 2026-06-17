<?php
// config/conexion.php

class Conexion {
    static public function conectar() {
        try {
            // Reemplaza 'tu_base_de_datos' por el nombre real que creaste en phpMyAdmin
            $link = new PDO("mysql:host=localhost;dbname=tienda_cases;charset=utf8", "root", "");
            $link->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $link;
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}