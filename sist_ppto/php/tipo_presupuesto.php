<?php
include_once('../DAL/tipo_presupuesto.php');
$tipo_presupuesto = new tipo_presupuesto();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$tipo_presupuesto->eliminar($id);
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
	$res=$tipo_presupuesto->buscarId($id);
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
		$tipo_presupuesto->setTipo_presupuesto($tipo_presupuesto);
		$res=$tipo_presupuesto->nuevo($tipo_presupuesto);
		$id_tipo_presupuesto=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$tipo_presupuesto->setId_tipo_presupuesto($id_tipo_presupuesto);
		$tipo_presupuesto->setTipo_presupuesto($tipo_presupuesto);
		$res=$tipo_presupuesto->modificar($tipo_presupuesto);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'tipo_presupuesto';
$primaryKey = 'id_tipo_presupuesto';
$columns = array(
	array( 'db' => '`tipo_presupuesto`',  'dt' => 0, 'field' => 'tipo_presupuesto' ),
	array( 'db' => '`id_tipo_presupuesto`','dt' => 1 ),array(
		'db'        => 'id_tipo_presupuesto',
		'dt'        => 1,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_tipo_presupuesto' )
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
