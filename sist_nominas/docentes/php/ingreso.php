<?php

//include_once('../DAL/usuario.php');
include_once('../../DAL/pp_profesor.php');
include_once('../../DAL/query.php');
$ObjUsuario = new pp_profesor();
$query= new query();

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
if(isset($_POST['u']) and isset($_POST['clave'])){
	$usuario=$_POST['u'];
	$clave=md5($_POST['clave']);

	
	$user = substr($usuario, 0, 20);
	//$user = $usuario;
    $domain = '@uniacc.edu';
    $ldaprdn  = $user.$domain;     // ldap rdn or dn
    $ldappass = $_POST['clave'];  // associated password
    //$ldappass = urlencode($_POST['clave']);
    //$ldappass = str_replace('%24', '$', $ldappass);
    //$ldappass = str_replace('%21', '!', $ldappass);
    //$ldappass = str_replace('%23', '#', $ldappass);
    //$ldappass = str_replace('%25', '%', $ldappass);
    //$ldappass = str_replace('%2F', '/', $ldappass);
    //$ldappass = str_replace('%28', '(', $ldappass);
    //$ldappass = str_replace('%29', ')', $ldappass);
    //$ldappass = str_replace('%3D', '=', $ldappass);
    //$ldappass = str_replace('%3F', '?', $ldappass);
    //$ldappass = str_replace('%5D', ']', $ldappass);
    //$ldappass = str_replace('%2A', '*', $ldappass);
    //$ldappass = str_replace('%40', '@', $ldappass);
    //$ldappass = str_replace('%26', '&', $ldappass);


    $logueado=false;
    $ldapconn = ldap_connect("172.16.1.97") or die("Could not connect to LDAP server.");
    if ($ldapconn) 
    {
        // binding to ldap server
        $ldapbind = ldap_bind($ldapconn, $ldaprdn, $ldappass);

        // verify binding
        if ($ldapbind) 
        {
            $logueado=true;
        }
        
    }
    if($logueado){
    	$sql="select * from pp_docente_ad where correo='".$user."';";
    	$res_rut = $query->select($sql);
    	$rut = $res_rut[0]['rut'];
		$res=$ObjUsuario->ingresoLdap($rut);
		@@session_start();
		// la siguiente linea la agrego Csantibanez para resolver un problema con las cookies, es una prueba
		session_regenerate_id(true);
		$_SESSION["id_profesor"]=$res[0]["id_profesor"];
		//$_SESSION["ci_profesor"]=$res[0]["ci_profesor"];
		$_SESSION["nombre"]=$res[0]["nombre"].' '.$res[0]["paterno"].' '.$res[0]["materno"];
		//$_SESSION["rut"]=$res[0]["rut"];
		$_SESSION["rut"]=strtoupper($res[0]["rut"]);

		
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	
	//$res=$ObjUsuario->ingreso($usuario,$clave);
	//print_r($res);exit;
	/*
	if(sizeof($res)>=1){
		
		@@session_start();
		$_SESSION["id_profesor"]=$res[0]["id_profesor"];
		//$_SESSION["ci_profesor"]=$res[0]["ci_profesor"];
		$_SESSION["nombre"]=$res[0]["nombre"].' '.$res[0]["paterno"].' '.$res[0]["materno"];
		$_SESSION["rut"]=$res[0]["rut"];

		
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	*/
	echo json_encode($data);
	exit;
}

?>
