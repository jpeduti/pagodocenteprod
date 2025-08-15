<?php

//include("DAL/const_local.php");
//include("DAL/usuario.php");

//$usuario = new usuario();

//id para ver como veria cualquier usuario
//$_SESSION["id_usuario"]=1;


//echo $_SESSION["id_usuario"];
//$_SESSION["perfil"]='admin';
@@session_start();

if(!isset($_SESSION["id_usuario"])){
   //header("Location:../../");

    header("Location: ingreso.php");
}

?>