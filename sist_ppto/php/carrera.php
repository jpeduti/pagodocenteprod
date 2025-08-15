<?php

include_once('../DAL/carrera.php');
$carrera = new carrera();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$carrera->eliminar($id);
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

	$res=$carrera->buscarId($id);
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
		$carrera->setCodigo_carrera($codigo_carrera);
		$carrera->setNombre_carrera($nombre_carrera);
		$carrera->setJornada($jornada);
		$carrera->setSede($sede);
		$carrera->setMonto_arancel($monto_arancel);
		$carrera->setMonto_arancel_referencial($monto_arancel_referencial);
		$res=$carrera->nuevo($carrera);
		$id_carrera=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$carrera->setId_carrera($id);
		$carrera->setCodigo_carrera($codigo_carrera);
		$carrera->setNombre_carrera($nombre_carrera);
		$carrera->setJornada($jornada);
		$carrera->setSede($sede);
		$carrera->setMonto_arancel($monto_arancel);
		$carrera->setMonto_arancel_referencial($monto_arancel_referencial);
		$res=$carrera->modificar($carrera);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'ppto_carrera';
$primaryKey = 'id_carrera';
$columns = array(
	array( 'db' => 'codigo_carrera',  'dt' => 0, 'field' => 'codigo_carrera' ),
	array( 'db' => 'nombre_carrera',  'dt' => 1, 'field' => 'nombre_carrera' ),
	array( 'db' => 'jornada',  'dt' => 2, 'field' => 'jornada' ),
	array( 'db' => 'sede',  'dt' => 3, 'field' => 'sede' ),
	array( 'db' => 'ano',  'dt' => 4, 'field' => 'ano' ),
	array( 'db' => 'monto_arancel',  'dt' => 5,'formatter' => function( $d, $row ) {
			return '$'.number_format($d,0,",",".");
		}, 'field' => 'monto_arancel' ),
	array( 'db' => 'monto_arancel_referencial',  'dt' => 6,'formatter' => function( $d, $row ) {
			return '$'.number_format($d,0,",",".");
		}, 'field' => 'monto_arancel_referencial' ),
	array( 'db' => 'id_carrera','dt' => 7,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_carrera' )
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
