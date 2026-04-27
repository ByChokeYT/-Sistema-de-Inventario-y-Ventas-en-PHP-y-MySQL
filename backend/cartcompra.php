<?php
/**
 * Gestión del Carrito de Compras en Sesión
 * Powered by Evilnapsis
 **/
session_start();

if(isset($_GET["opt"])){
    // Inicializar carro si no existe
    if(!isset($_SESSION["cart_compra"])){
        $_SESSION["cart_compra"] = array();
    }

    $opt = $_GET["opt"];

    // Agregar producto al carro
    if($opt == "add"){
        $product_id = $_POST["product_id"];
        $q = $_POST["q"];

        if(!empty($product_id) && $q > 0){
            $found = false;
            foreach($_SESSION["cart_compra"] as &$item){
                if($item["product_id"] == $product_id){
                    $item["q"] += $q;
                    $found = true;
                    break;
                }
            }
            if(!$found){
                $_SESSION["cart_compra"][] = array("product_id" => $product_id, "q" => $q);
            }
        }
        header("Location: ../?view=nuevacompra");
    }

    // Eliminar producto del carro
    if($opt == "del"){
        $id = $_GET["id"];
        if(isset($_SESSION["cart_compra"][$id])){
            unset($_SESSION["cart_compra"][$id]);
            // Re-indexar array
            $_SESSION["cart_compra"] = array_values($_SESSION["cart_compra"]);
        }
        header("Location: ../?view=nuevacompra");
    }

    // Limpiar carro
    if($opt == "clear"){
        unset($_SESSION["cart_compra"]);
        header("Location: ../?view=nuevacompra");
    }
}
?>
