<?php
include_once('../DAL/carrera.php');
$carrera = new carrera();
$filtro="";
if(isset($_GET['id_ceco'])){
	$id_ceco=$_GET['id_ceco'];
	/*if($id_ceco=='null'){
		$id_ceco=0;
	}
	if($id_ceco==11){
		$filtro=" and sede = 'SANTIAGO'";
	}
	elseif($id_ceco==17){
		$filtro=" and sede = 'VIÑA DEL MAR'";
	}
	elseif($id_ceco==14){
		$filtro=" and sede = 'TEMUCO'";
	}
	elseif($id_ceco==3){
		$filtro=" and sede = 'CONCEPCION'";
	}
	elseif($id_ceco==8){
		$filtro=" and sede = 'RANCAGUA'";
	}
	elseif($id_ceco==5){
		$filtro=" and sede = 'E-LEARNING'";
	}else{
		$filtro=" and sede = ''";
	}
	*/
	$filtro=' and id_ceco = '.$id_ceco;
}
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
		$res=$carrera->nuevo($carrera);
		$id_carrera=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$carrera->setId_carrera($id);
		$carrera->setCodigo_carrera($codigo_carrera);
		$carrera->setNombre_carrera($nombre_carrera);
		$carrera->setJornada($jornada);
		$carrera->setSede($sede);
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
	array( 'db' => 'valor_matricula_carrera',  'dt' => 7,'formatter' => function( $d, $row ) {
			return '$'.number_format($d,0,",",".");
		}, 'field' => 'valor_matricula_carrera' ),
	array( 'db' => 'id_carrera','dt' => 8,
		'formatter' => function( $d, $row ) {
			$sel="<button onClick='javascript:seleccionar_carrera(\"".$d."\",\"Carrera : ".$row[nombre_carrera]."\",\"".$row[codigo_carrera]."\",\"$".number_format($row[monto_arancel],0,",",".")."\",\"$".number_format($row[monto_arancel_referencial],0,",",".")."\",\"".$row[valor_matricula_carrera]."\");'><img src='images/sel.png'/></button>";
			$d='<center>'.$sel.'</center>';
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
$extraWhere = ' 1=1 and ano = 2020 '.$filtro;;
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
