<?php
include_once('../DAL/descripcion.php');
$descripcion = new descripcion();
if(isset($_GET['id_cuenta_contable']) and isset($_GET['id_categoria'])){
	$id_categoria=$_GET['id_categoria'];
	$id_cuenta_contable=$_GET['id_cuenta_contable'];
	$res_buscar=$descripcion->buscar_cuenta_contable($id_cuenta_contable,$id_categoria);
	if(sizeof($res_buscar)==0){
		$res=$descripcion->agregar_cuenta_contable($id_cuenta_contable,$id_categoria);
	}else{
		$res=$descripcion->quitar_cuenta_contable($id_cuenta_contable,$id_categoria);
	}

	if($res==1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
};
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$descripcion->eliminar($id);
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
	$res=$descripcion->buscarId($id);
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
		$descripcion->setNombre_descripcion($nombre_descripcion);
		$descripcion->setTipo_categoria($tipo_categoria);
		$res=$descripcion->nuevo($descripcion);
		$id_descripcion=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$descripcion->setId_descripcion($id);
		$descripcion->setNombre_descripcion($nombre_descripcion);
		$descripcion->setTipo_categoria($tipo_categoria);
		$res=$descripcion->modificar($descripcion);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'ppto_descripcion';
$primaryKey = 'id_descripcion';
$columns = array(
	array( 'db' => 'nombre_descripcion',  'dt' => 0, 'field' => 'nombre_descripcion' ),
	array( 'db' => 'nombre_tipo_categoria',  'dt' => 1, 'field' => 'nombre_tipo_categoria' ),
	array( 'db' => '1','dt' => 2,
		'formatter' => function( $d, $row ) {
			$des = new descripcion();
			$res_total = $des->getCantidadCuentas($row["id_descripcion"]);
			$editar='<a href="#" onclick="cuentas_contables('.$row["id_descripcion"].',\''.$row["nombre_descripcion"].'\');return false;">('.sizeof($res_total).') Agregar</a>';
			$d=$editar;
			return $d;
		}, 'field' => '1' ),
	array( 'db' => 'id_descripcion','dt' => 3,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar_categoria(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar_categoria(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_descripcion' )
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
$joinQuery = " FROM {$table} as d inner join ppto_tipo_categoria as tp on d.tipo_categoria = tp.id_tipo_categoria";
$extraWhere = ' 1=1 ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>