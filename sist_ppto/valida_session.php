<?php
include("DAL/const_local.php");
include("DAL/usuario.php");
$usuario = new usuario();
//id para ver como veria cualquier usuario
//$_SESSION["id_usuario"]=142;


//echo $_SESSION["id_usuario"];
//$_SESSION["perfil"]='admin';
@@session_start();
if(!isset($_SESSION["id_usuario"])){
   header("Location:../../");
    
}
$res_perfil = $usuario->getPerfil($_SESSION["id_usuario"]);
if(sizeof($res_perfil)==0){
	echo "<script>alert('Usted no tiene acceso al sistema');location.href='../../';</script>";
	exit;
}
$res_perfil =$res_perfil[0];

$_SESSION["perfil"]=$res_perfil["nombre_perfil"];
ini_set('session.gc_maxlifetime', 3600);
date_default_timezone_set("America/Santiago");
?>