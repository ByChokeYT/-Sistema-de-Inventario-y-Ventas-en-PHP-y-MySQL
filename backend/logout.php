<?php
/**
 * Salir del Sistema
 **/
session_start();
// Destruimos la sesión activa
session_destroy();
// Redirigimos al formulario de login
header("Location: ../login.php");
?>
