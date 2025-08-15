<?php
include_once('../DAL/cuenta_contable.php');
$cuenta_contable = new cuenta_contable();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$cuenta_contable->eliminar($id);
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
	$res=$cuenta_contable->buscarId($id);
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
		$cuenta_contable->setCodigo_cuenta_contable($codigo_cuenta_contable);
		$cuenta_contable->setNombre_cuenta_contable($nombre_cuenta_contable);
		$cuenta_contable->setDescripcion_cuenta_contable($descripcion_cuenta_contable);
		$cuenta_contable->setVigencia_cuenta_contable($vigencia_cuenta_contable);
		$res=$cuenta_contable->nuevo($cuenta_contable);
		$id_cuenta_contable=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$cuenta_contable->setId_cuenta_contable($id);
		$cuenta_contable->setCodigo_cuenta_contable($codigo_cuenta_contable);
		$cuenta_contable->setNombre_cuenta_contable($nombre_cuenta_contable);
		$cuenta_contable->setDescripcion_cuenta_contable($descripcion_cuenta_contable);
		$cuenta_contable->setVigencia_cuenta_contable($vigencia_cuenta_contable);
		$res=$cuenta_contable->modificar($cuenta_contable);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'ppto_cuenta_contable';
$primaryKey = 'id_cuenta_contable';
$columns = array(
	array( 'db' => 'codigo_cuenta_contable',  'dt' => 0, 'field' => 'codigo_cuenta_contable' ),
	array( 'db' => 'nombre_cuenta_contable',  'dt' => 1, 'field' => 'nombre_cuenta_contable' ),
	array( 'db' => 'descripcion_cuenta_contable',  'dt' => 2, 'field' => 'descripcion_cuenta_contable' ),
	array( 'db' => 'vigencia_cuenta_contable',  'dt' => 3,'formatter' => function( $d, $row ) {
			if($d=='1'){
				$d='Si';
			}else{
				$d='No';
			}
			return $d;
		}, 'field' => 'vigencia_cuenta_contable' ),
	array( 'db' => 'id_cuenta_contable','dt' => 4 ),array(
		'db'        => 'id_cuenta_contable',
		'dt'        => 4,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_cuenta_contable' )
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
