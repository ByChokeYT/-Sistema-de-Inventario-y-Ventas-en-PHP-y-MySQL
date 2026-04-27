<?php
/**
 * Backend para Categorías
 * Powered by Evilnapsis
 **/
require_once("database.php");

if(isset($_GET["opt"])){
    $db = Database::getCon();
    $opt = $_GET["opt"];

    // Agregar categoría
    if($opt == "add"){
        $name = $_POST["name"];
        $sql = "INSERT INTO category (name, created_at) VALUES (?, NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name]);
        header("Location: ../?view=categorias&opt=all");
    }

    // Actualizar categoría
    if($opt == "update"){
        $id = $_POST["id"];
        $name = $_POST["name"];
        $sql = "UPDATE category SET name=? WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $id]);
        header("Location: ../?view=categorias&opt=all");
    }

    // Eliminar categoría
    if($opt == "del"){
        $id = $_GET["id"];
        // Nota: En un sistema real deberíamos verificar si hay productos asociados antes de borrar
        $sql = "DELETE FROM category WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        header("Location: ../?view=categorias&opt=all");
    }
}
?>
