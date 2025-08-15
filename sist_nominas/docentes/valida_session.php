<?php
@@session_start();
@@ini_set('session.gc_maxlifetime', 3600);
//horario verano
date_default_timezone_set("America/Santiago");
//horario invierno
//date_default_timezone_set("America/La_Paz");

if(!isset($_SESSION["id_profesor"])){
    header("Location:ingreso.php");
    
}
?>