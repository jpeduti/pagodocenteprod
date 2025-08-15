<?php
//include_once('../DAL/usuario.php');
include_once('../DAL/usuario.php');
$ObjUsuario = new usuario();
/*
if(isset($_POST['clave_repite'])){
	extract($_POST);
	$res_u = $ObjUsuario->buscarClave($_SESSION["ci_profesor"],md5($clave));
	
	if(sizeof($res_u)>0){
		$res = $ObjUsuario->cambio_clave($res_u[0]["ci_profesor"],md5($clave_repite));
	}else{
		$res=0;
	}
	if($res==1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
*/
if(isset($_POST['u']) and isset($_POST['clave'])){
	$usuario=$_POST['u'];
	$clave=md5($_POST['clave']);

	$res=$ObjUsuario->ingreso($usuario,$clave);
	if(sizeof($res)>=1){
		
		@session_start();
		$_SESSION["id_usuario"]=$res[0]["id_usuario"];
		//$_SESSION["ci_profesor"]=$res[0]["ci_profesor"];
		$_SESSION["nombre"]=$res[0]["nombre_usuario"];
		$_SESSION["nombre_usuario"]=$res[0]["nombre_usuario"];
		$_SESSION["rut"]=$res[0]["rut_usuario"];

		
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}

?>
