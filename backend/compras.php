<?php
/**
 * Backend para Procesar Compras
 * Powered by Evilnapsis
 **/
session_start();
require_once("database.php");

if(!isset($_SESSION["user_id"])){
    die("No autorizado");
}

if(isset($_GET["opt"])){
    $db = Database::getCon();
    $opt = $_GET["opt"];

    // Procesar nueva compra
    if($opt == "add"){
        $person_id = !empty($_POST["person_id"]) ? $_POST["person_id"] : null;
        $total = $_POST["total"];
        $user_id = $_SESSION["user_id"];
        $operation_type_id = 1; // 1 = Compra (Entrada)

        $cart = isset($_SESSION["cart_compra"]) ? $_SESSION["cart_compra"] : array();
        if(count($cart) == 0){
            die("El carro de compras está vacío.");
        }

        try {
            $db->beginTransaction();

            // 1. Insertar en tabla sell (cabecera)
            $sql_sell = "INSERT INTO sell (person_id, user_id, operation_type_id, total, created_at) VALUES (?, ?, ?, ?, NOW())";
            $stmt_sell = $db->prepare($sql_sell);
            $stmt_sell->execute([$person_id, $user_id, $operation_type_id, $total]);
            $sell_id = $db->lastInsertId();

            // 2. Insertar en tabla operation (detalle)
            $sql_op = "INSERT INTO operation (product_id, q, operation_type_id, sell_id, created_at) VALUES (?, ?, ?, ?, NOW())";
            $stmt_op = $db->prepare($sql_op);
            foreach($cart as $item){
                $stmt_op->execute([$item["product_id"], $item["q"], $operation_type_id, $sell_id]);
            }

            // 3. Limpiar carro
            unset($_SESSION["cart_compra"]);

            $db->commit();
            header("Location: ../?view=compras&opt=all");
        } catch (Exception $e) {
            $db->rollBack();
            die("Error al procesar la compra: " . $e->getMessage());
        }
    }

    // Eliminar compra
    if($opt == "del"){
        $id = $_GET["id"];
        try {
            $db->beginTransaction();
            // Borrar detalles primero
            $db->prepare("DELETE FROM operation WHERE sell_id=?")->execute([$id]);
            // Borrar cabecera
            $db->prepare("DELETE FROM sell WHERE id=?")->execute([$id]);
            $db->commit();
            header("Location: ../?view=compras&opt=all");
        } catch (Exception $e) {
            $db->rollBack();
            die("Error al eliminar: " . $e->getMessage());
        }
    }
}
?>
