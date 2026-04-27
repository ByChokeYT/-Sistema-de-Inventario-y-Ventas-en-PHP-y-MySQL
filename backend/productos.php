<?php
/**
 * Backend para Productos
 * Powered by Evilnapsis
 **/
session_start();
require_once("database.php");

if(isset($_GET["opt"])){
    $db = Database::getCon();
    $opt = $_GET["opt"];

    // Agregar producto
    if($opt == "add"){
        $name = $_POST["name"];
        $barcode = $_POST["barcode"];
        $description = $_POST["description"];
        $category_id = !empty($_POST["category_id"]) ? $_POST["category_id"] : null;
        $price_in = $_POST["price_in"];
        $price_out = $_POST["price_out"];
        $inventary_min = $_POST["inventary_min"];
        $user_id = $_SESSION["user_id"];
        $is_active = isset($_POST["is_active"]) ? 1 : 0;

        $sql = "INSERT INTO product (name, barcode, description, category_id, price_in, price_out, inventary_min, user_id, is_active, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $barcode, $description, $category_id, $price_in, $price_out, $inventary_min, $user_id, $is_active]);
        
        header("Location: ../?view=productos&opt=all");
    }

    // Actualizar producto
    if($opt == "update"){
        $id = $_POST["id"];
        $name = $_POST["name"];
        $barcode = $_POST["barcode"];
        $description = $_POST["description"];
        $category_id = !empty($_POST["category_id"]) ? $_POST["category_id"] : null;
        $price_in = $_POST["price_in"];
        $price_out = $_POST["price_out"];
        $inventary_min = $_POST["inventary_min"];
        $is_active = isset($_POST["is_active"]) ? 1 : 0;

        $sql = "UPDATE product SET name=?, barcode=?, description=?, category_id=?, price_in=?, price_out=?, inventary_min=?, is_active=? WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $barcode, $description, $category_id, $price_in, $price_out, $inventary_min, $is_active, $id]);
        
        header("Location: ../?view=productos&opt=all");
    }

    // Eliminar producto
    if($opt == "del"){
        $id = $_GET["id"];
        $sql = "DELETE FROM product WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
        header("Location: ../?view=productos&opt=all");
    }
}
?>
