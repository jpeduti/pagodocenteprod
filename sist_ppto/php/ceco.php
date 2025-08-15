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
	array( 'db' => '1','dt' => 2,
		'formatter' => function( $d, $row ) {
			$cec = new ceco();
			$res_total = $cec->getCantidadCategorias($row["id_ceco"]);
			$editar='<a href="#" onclick="categorias('.$row["id_ceco"].',\''.$row["nombre_ceco"].'\');return false;">('.sizeof($res_total).') Agregar</a>';
			$d=$editar;
			return $d;
		}, 'field' => '1' ),
	array( 'db' => 'id_ceco','dt' => 3 ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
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
