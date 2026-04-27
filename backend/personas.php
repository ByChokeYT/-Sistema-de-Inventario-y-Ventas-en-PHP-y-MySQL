<?php
/**
 * Backend para Personas (Clientes y Proveedores)
 * Powered by Evilnapsis
 **/
require_once("database.php");

if(isset($_GET["opt"])){
    $db = Database::getCon();
    $opt = $_GET["opt"];

    // Agregar persona
    if($opt == "add"){
        $name = $_POST["name"];
        $lastname = $_POST["lastname"];
        $phone1 = $_POST["phone1"];
        $email1 = $_POST["email1"];
        $kind = $_POST["kind"]; // 1 para Cliente, 2 para Proveedor

        $sql = "INSERT INTO person (name, lastname, phone1, email1, kind, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $lastname, $phone1, $email1, $kind]);

        $view = ($kind == 1) ? "clientes" : "proveedores";
        header("Location: ../?view=$view&opt=all");
    }

    // Actualizar persona
    if($opt == "update"){
        $id = $_POST["id"];
        $name = $_POST["name"];
        $lastname = $_POST["lastname"];
        $phone1 = $_POST["phone1"];
        $email1 = $_POST["email1"];
        $kind = $_POST["kind"];

        $sql = "UPDATE person SET name=?, lastname=?, phone1=?, email1=? WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $lastname, $phone1, $email1, $id]);

        $view = ($kind == 1) ? "clientes" : "proveedores";
        header("Location: ../?view=$view&opt=all");
    }

    // Eliminar persona
    if($opt == "del"){
        $id = $_GET["id"];
        $kind = $_GET["kind"];
        $sql = "DELETE FROM person WHERE id=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);

        $view = ($kind == 1) ? "clientes" : "proveedores";
        header("Location: ../?view=$view&opt=all");
    }
}
?>
