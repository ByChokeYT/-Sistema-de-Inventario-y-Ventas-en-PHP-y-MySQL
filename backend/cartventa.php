<?php
/**
 * Gestión del Carrito de Ventas en Sesión
 * Powered by Evilnapsis
 **/
session_start();

if(isset($_GET["opt"])){
    if(!isset($_SESSION["cart_venta"])){
        $_SESSION["cart_venta"] = array();
    }

    $opt = $_GET["opt"];

    if($opt == "add"){
        $product_id = $_POST["product_id"];
        $q = $_POST["q"];

        if(!empty($product_id) && $q > 0){
            $found = false;
            foreach($_SESSION["cart_venta"] as &$item){
                if($item["product_id"] == $product_id){
                    $item["q"] += $q;
                    $found = true;
                    break;
                }
            }
            if(!$found){
                $_SESSION["cart_venta"][] = array("product_id" => $product_id, "q" => $q);
            }
        }
        header("Location: ../?view=nuevaventa");
    }

    if($opt == "del"){
        $id = $_GET["id"];
        if(isset($_SESSION["cart_venta"][$id])){
            unset($_SESSION["cart_venta"][$id]);
            $_SESSION["cart_venta"] = array_values($_SESSION["cart_venta"]);
        }
        header("Location: ../?view=nuevaventa");
    }

    if($opt == "clear"){
        unset($_SESSION["cart_venta"]);
        header("Location: ../?view=nuevaventa");
    }
}
?>
