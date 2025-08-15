<?php
include_once('../DAL/tipo_categoria.php');
$tipo_categoria = new tipo_categoria();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$tipo_categoria->eliminar($id);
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
	$res=$tipo_categoria->buscarId($id);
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
		$tipo_categoria->setNombre_tipo_categoria($nombre_tipo_categoria);
		$res=$tipo_categoria->nuevo($tipo_categoria);
		$id_tipo_categoria=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$tipo_categoria->setId_tipo_categoria($id_tipo_categoria);
		$tipo_categoria->setNombre_tipo_categoria($nombre_tipo_categoria);
		$res=$tipo_categoria->modificar($tipo_categoria);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'ppto_tipo_categoria';
$primaryKey = 'id_tipo_categoria';
$columns = array(
	array( 'db' => 'nombre_tipo_categoria',  'dt' => 0, 'field' => 'nombre_tipo_categoria' ),
	array( 'db' => 'id_tipo_categoria','dt' => 1 ),array(
		'db'        => 'id_tipo_categoria',
		'dt'        => 1,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_tipo_categoria' )
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
$joinQuery = " FROM {$table} ";
$extraWhere = ' 1=1 ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
