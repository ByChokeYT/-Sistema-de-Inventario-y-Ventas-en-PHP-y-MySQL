<?php
/**
 * Algoritmo de Acceso al Sistema
 * Powered by Evilnapsis
 **/
session_start();
require_once("database.php");

// Verificamos si se enviaron las credenciales
if(isset($_POST["username"]) && isset($_POST["password"])){
    $db = Database::getCon();
    $username = $_POST["username"];
    // Cifrado de contraseña solicitado: sha1(md5())
    $password = sha1(md5($_POST["password"]));

    // Buscamos al usuario en la base de datos
    $sql = "SELECT id FROM user WHERE username=? AND password=? AND is_active=1";
    $stmt = $db->prepare($sql);
    $stmt->execute([$username, $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si el usuario existe, iniciamos sesión
    if($user){
        $_SESSION["user_id"] = $user["id"];
        header("Location: ../");
    }else{
        // Si no existe, regresamos con error
        header("Location: ../login.php?error=1");
    }
}else{
    // Si no se enviaron datos, regresamos al login
    header("Location: ../login.php");
}
?>
