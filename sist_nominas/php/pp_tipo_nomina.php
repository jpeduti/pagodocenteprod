<?php
include_once('../DAL/pp_tipo_nomina.php');
$pp_tipo_nomina = new pp_tipo_nomina();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$pp_tipo_nomina->eliminar($id);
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
	$res=$pp_tipo_nomina->buscarId($id);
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
		$pp_tipo_nomina->setTipo_nomina($tipo_nomina);
		$res=$pp_tipo_nomina->nuevo($pp_tipo_nomina);
		$id_pp_tipo_nomina=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$pp_tipo_nomina->setTipo_nomina($tipo_nomina);
		$res=$pp_tipo_nomina->modificar($pp_tipo_nomina);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$i=0;
$table = 'pp_tipo_nomina';
$primaryKey = 'id_pp_tipo_nomina';
$columns = array(
	array( 'db' => 'id_pp_tipo_nomina','dt' => $i++ ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_pp_tipo_nomina' )
);
$sql_details = array(
	'user' => cUsuario,
	'pass' => cPassword,
	'db'   => cBaseDatos,
	'host' => cServidor
);
$joinQuery = " FROM $table ";
$extraWhere = ' 1=1 ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
