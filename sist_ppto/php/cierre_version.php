<?php
include_once('../DAL/version.php');
$version = new version();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$version->eliminar($id);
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
	$res=$version->buscarId($id);
	$res[0]["fecha_inicio"]=date("d-m-Y",strtotime($res[0]["fecha_inicio"]));
	$res[0]["fecha_termino"]=date("d-m-Y",strtotime($res[0]["fecha_termino"]));
	$res[0]["fecha_inicio_modificacion"]=date("d-m-Y",strtotime($res[0]["fecha_inicio_modificacion"]));
	$res[0]["fecha_termino_modificacion"]=date("d-m-Y",strtotime($res[0]["fecha_termino_modificacion"]));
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
		$version->setAno($ano);
		$version->setDescripcion($descripcion);
		$version->setFecha_inicio($fecha_inicio);
		$version->setFecha_termino($fecha_termino);
		$version->setFecha_inicio_modificacion($fecha_inicio_modificacion);
		$version->setFecha_termino_modificacion($fecha_termino_modificacion);
		$version->setVersion_final($version_final);
		$version->setId_tipo_presupuesto($id_tipo_presupuesto);
		$res=$version->nuevo($version);
		$id_version=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$version->setId_version($id);
		$version->setAno($ano);
		$version->setDescripcion($descripcion);
		$version->setFecha_inicio($fecha_inicio);
		$version->setFecha_termino($fecha_termino);
		$version->setFecha_inicio_modificacion($fecha_inicio_modificacion);
		$version->setFecha_termino_modificacion($fecha_termino_modificacion);
		$version->setVersion_final($version_final);
		$version->setId_tipo_presupuesto($id_tipo_presupuesto);
		$res=$version->modificar($version);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'ppto_version';
$primaryKey = 'v.id_version';
$columns = array(
	array( 'db' => 'v.ano',  'dt' => 0, 'field' => 'v.ano' ),
	array( 'db' => 'descripcion',  'dt' => 1, 'field' => 'descripcion' ),
	array( 'db' => 'fecha_inicio',  'dt' => 2,
	'formatter' => function( $d, $row ) {
			return date("d-m-Y",strtotime($d));
		}, 'field' => 'fecha_inicio' ),
	array( 'db' => 'fecha_termino',  'dt' => 3,
	'formatter' => function( $d, $row ) {
			return date("d-m-Y",strtotime($d));
		}, 'field' => 'fecha_termino' ),
	array( 'db' => 'fecha_inicio_modificacion',  'dt' => 4,
	'formatter' => function( $d, $row ) {
			return date("d-m-Y",strtotime($d));
		}, 'field' => 'fecha_inicio_modificacion' ),
	array( 'db' => 'fecha_termino_modificacion',  'dt' => 5,
	'formatter' => function( $d, $row ) {
			return date("d-m-Y",strtotime($d));
		}, 'field' => 'fecha_termino_modificacion' ),
	array( 'db' => 'version_final',  'dt' => 6,
		'formatter' => function( $d, $row ) {
			if($d=='S'){
				$d='Si';
			}else{
				$d='No';
			}
			return $d;
		}, 'field' => 'version_final' ),
	array( 'db' => 'tipo_presupuesto',  'dt' => 7,
		'formatter' => function( $d, $row ) {
			return $d;
		}, 'field' => 'tipo_presupuesto' ),
	array( 'db' => 'v.id_version','dt' => 8,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'v.id_version' )
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
$joinQuery = " FROM {$table} as v inner join ppto_tipo_presupuesto as t on v.id_tipo_presupuesto = t.id_tipo_presupuesto inner join ppto_presupuesto as p on p.id_version = v.id_version";
$extraWhere = ' 1=1 ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
