<?php
include_once('../DAL/perfil.php');
$perfil = new perfil();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$perfil->eliminar($id);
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
	$res=$perfil->buscarId($id);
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
		$perfil->setNombre_perfil($nombre_perfil);
		$res=$perfil->nuevo($perfil);
		$id_perfil=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$perfil->setId_perfil($id_perfil);
		$perfil->setNombre_perfil($nombre_perfil);
		$res=$perfil->modificar($perfil);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'perfil';
$primaryKey = 'id_perfil';
$columns = array(
	array( 'db' => '`nombre_perfil`',  'dt' => 0, 'field' => 'nombre_perfil' ),
	array( 'db' => '`id_perfil`','dt' => 1 ),array(
		'db'        => 'id_perfil',
		'dt'        => 1,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_perfil' )
);
$sql_details = array(
	'user' => cUsuario,
	'pass' => cPassword,
	'db'   => cBaseDatos,
	'host' => cServidor
);
$joinQuery = " FROM `{$table}` ";
$extraWhere = ' 1=1 ';
require( '../lib/sspc.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
