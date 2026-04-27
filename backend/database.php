<?php
/**
 * Clase Database para la conexión a la base de datos usando PDO
 * Basado en la guía de Evilnapsis
 **/
class Database {
    private static $db = null;
    private static $pdo = null;

    private function __construct() {
        $host = "localhost";
        $dbname = "inventoryphp";
        $username = "root";
        $password = "";

        try {
            // Conexión usando PDO
            self::$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$pdo->exec("set names utf8");
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    public static function getCon() {
        if (self::$db == null) {
            self::$db = new self();
        }
        return self::$pdo;
    }
}
?>
