<?php
include_once('../DAL/ceco.php');
$ceco = new ceco();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$ceco->eliminar($id);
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
	$res=$ceco->buscarId($id);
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
		$ceco->setCodigo_ceco($codigo_ceco);
		$ceco->setNombre_ceco($nombre_ceco);
		$res=$ceco->nuevo($ceco);
		$id_ceco=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$ceco->setId_ceco($id_ceco);
		$ceco->setCodigo_ceco($codigo_ceco);
		$ceco->setNombre_ceco($nombre_ceco);
		$res=$ceco->modificar($ceco);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'ppto_ceco';
$primaryKey = 'id_ceco';
$columns = array(
	array( 'db' => 'codigo_ceco',  'dt' => 0, 'field' => 'codigo_ceco' ),
	array( 'db' => 'nombre_ceco',  'dt' => 1, 'field' => 'nombre_ceco' ),
	array( 'db' => 'id_ceco','dt' => 2 ),array(
		'db'        => 'id_ceco',
		'dt'        => 2,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:agregar_ceco(\"".$d."\");'><img src='images/sel.png'/>Agregar</button>";
		
			$d='<center>'.$editar.'</center>';
			return $d;
		}, 'field' => 'id_ceco' )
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
