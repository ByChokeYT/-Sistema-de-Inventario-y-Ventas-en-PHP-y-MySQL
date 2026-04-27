<?php
/**
 * Backend para Procesar Ventas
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

    if($opt == "add"){
        $person_id = !empty($_POST["person_id"]) ? $_POST["person_id"] : null;
        $total = $_POST["total"];
        $user_id = $_SESSION["user_id"];
        $operation_type_id = 2; // 2 = Venta (Salida)

        $cart = isset($_SESSION["cart_venta"]) ? $_SESSION["cart_venta"] : array();
        if(count($cart) == 0){
            die("No hay productos para vender.");
        }

        try {
            $db->beginTransaction();

            // 1. Validar existencias
            foreach($cart as $item){
                $p_id = $item["product_id"];
                $q_requested = $item["q"];

                // Calcular stock actual
                $stmt_in = $db->prepare("SELECT sum(q) as total_in FROM operation WHERE product_id=? AND operation_type_id=1");
                $stmt_in->execute([$p_id]);
                $total_in = $stmt_in->fetch(PDO::FETCH_ASSOC)["total_in"] ?? 0;

                $stmt_out = $db->prepare("SELECT sum(q) as total_out FROM operation WHERE product_id=? AND operation_type_id=2");
                $stmt_out->execute([$p_id]);
                $total_out = $stmt_out->fetch(PDO::FETCH_ASSOC)["total_out"] ?? 0;

                $stock_actual = $total_in - $total_out;

                if($q_requested > $stock_actual){
                    $p_info = $db->prepare("SELECT name FROM product WHERE id=?");
                    $p_info->execute([$p_id]);
                    $p_name = $p_info->fetch(PDO::FETCH_ASSOC)["name"];
                    throw new Exception("Stock insuficiente para: " . $p_name . " (Disponible: $stock_actual)");
                }
            }

            // 2. Insertar cabecera
            $sql_sell = "INSERT INTO sell (person_id, user_id, operation_type_id, total, created_at) VALUES (?, ?, ?, ?, NOW())";
            $stmt_sell = $db->prepare($sql_sell);
            $stmt_sell->execute([$person_id, $user_id, $operation_type_id, $total]);
            $sell_id = $db->lastInsertId();

            // 3. Insertar detalles
            $sql_op = "INSERT INTO operation (product_id, q, operation_type_id, sell_id, created_at) VALUES (?, ?, ?, ?, NOW())";
            $stmt_op = $db->prepare($sql_op);
            foreach($cart as $item){
                $stmt_op->execute([$item["product_id"], $item["q"], $operation_type_id, $sell_id]);
            }

            // 4. Limpiar carro
            unset($_SESSION["cart_venta"]);

            $db->commit();
            header("Location: ../?view=ventas&opt=all");
        } catch (Exception $e) {
            $db->rollBack();
            die("Error al procesar la venta: " . $e->getMessage());
        }
    }

    if($opt == "del"){
        $id = $_GET["id"];
        try {
            $db->beginTransaction();
            $db->prepare("DELETE FROM operation WHERE sell_id=?")->execute([$id]);
            $db->prepare("DELETE FROM sell WHERE id=?")->execute([$id]);
            $db->commit();
            header("Location: ../?view=ventas&opt=all");
        } catch (Exception $e) {
            $db->rollBack();
            die("Error al eliminar: " . $e->getMessage());
        }
    }
}
?>
