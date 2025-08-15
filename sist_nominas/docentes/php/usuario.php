<?php
include_once('../DAL/usuario.php');
$usuario = new usuario();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$usuario->eliminar($id);
	if($res==1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
};
if(isset($_GET['modificar'])){
	$id=$_GET['modificar'];
	$res=$usuario->buscarId($id);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if($_POST)
{
	extract($_POST);
	if($accion=='nuevo'){
		$usuario->setRut_usuario($rut_usuario);
		$usuario->setId_turno($id_turno);
		$usuario->setNombre_usuario($nombre_usuario);
		$usuario->setId_perfil($id_perfil);
		$usuario->setId_tipo_usuario($id_tipo_usuario);
		$usuario->setClave(md5($clave_usuario));
		$usuario->setCorreo($correo);
		$usuario->setFecha_modificado(date("Y-m-d H:i:s"));
		$usuario->setUsuario_modifica($_SESSION["id_usuario"]);
		$res=$usuario->nuevo($usuario);
		$id_usuario=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$usuario->setId_usuario($id);
		$usuario->setRut_usuario($rut_usuario);
		$usuario->setId_turno($id_turno);
		$usuario->setNombre_usuario($nombre_usuario);
		$usuario->setId_tipo_usuario($id_tipo_usuario);
		$usuario->setId_perfil($id_perfil);
		
		if(!$clave_usuario == ''){
			$usuario->setClave(md5($clave_usuario));
		}
		
		$usuario->setCorreo($correo);
		$usuario->setFecha_modificado(date("Y-m-d H:i:s"));
		$usuario->setUsuario_modifica($_SESSION["id_usuario"]);
		$res=$usuario->modificar($usuario);
		
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'usuario';
$primaryKey = 'id_usuario';
$columns = array(
	array( 'db' => '`rut_usuario`',  'dt' => 0, 'field' => 'rut_usuario' ),
	array( 'db' => '`nombre_usuario`',  'dt' => 1, 'field' => 'nombre_usuario' ),
	array( 'db' => '`nombre_perfil`',  'dt' => 2, 'field' => 'nombre_perfil' ),
	array( 'db' => '`id_usuario`','dt' => 3 ),array(
		'db'        => 'id_usuario',
		'dt'        => 3,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$sel='<input type="checkbox" value="'.$d.'" class="chk_usuario"/>';
			$d='<center>'.$sel.'</center>';
			return $d;
		}, 'field' => 'id_usuario' )
);
$sql_details = array(
	'user' => cUsuario,
	'pass' => cPassword,
	'db'   => cBaseDatos,
	'host' => cServidor
);
$joinQuery = " FROM `{$table}` AS u INNER JOIN perfil AS p ON u.id_perfil = p.id_perfil";
$extraWhere = ' 1=1 ';
require( '../lib/sspc.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
