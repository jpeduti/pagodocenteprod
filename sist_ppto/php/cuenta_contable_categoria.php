<?php
include_once('../DAL/cuenta_contable.php');
include_once('../DAL/descripcion.php');
$cuenta_contable = new cuenta_contable();
$descripcion = new descripcion();
$GLOBALS["id_categoria_cuenta"]=0;
if(isset($_GET['id_categoria'])){
	$GLOBALS["id_categoria_cuenta"]=$_GET['id_categoria'];
};
if(isset($_GET['asociada'])){
	$asociada=$_GET['asociada'];
}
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
$primaryKey = 'c.id_cuenta_contable';
$columns = array(
	array( 'db' => 'codigo_cuenta_contable',  'dt' => 0, 'field' => 'codigo_cuenta_contable' ),
	array( 'db' => 'nombre_cuenta_contable',  'dt' => 1, 'field' => 'nombre_cuenta_contable' ),
	array( 'db' => 'descripcion_cuenta_contable',  'dt' => 2, 'field' => 'descripcion_cuenta_contable' ),
	array( 'db' => 'c.id_cuenta_contable','dt' => 3,
		'formatter' => function( $d, $row ) {
			$descripcion = new descripcion();
			$res=$descripcion->buscar_cuenta_contable($row["id_cuenta_contable"],$GLOBALS["id_categoria_cuenta"]);

			if(sizeof($res)==1){
				$checked='checked="checked"';
			}else{
				$checked='';
			}
			$chk='<input  type="checkbox" '.$checked.' class="chk_cuenta_contable" data-id="'.$row["id_cuenta_contable"].'" value="">';
			$d='<center>'.$chk.'</center>';
			//$d=print_r($row,true);
			return $d;
		}, 'field' => 'id_cuenta_contable' )
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
if($asociada==0){
	$joinQuery = " FROM {$table} as c inner join ppto_categoria_cuenta as cc on c.id_cuenta_contable=cc.id_cuenta_contable ";
	$extraWhere = ' 1=1 and cc.id_descripcion='.$GLOBALS["id_categoria_cuenta"].' ';
}else{
	$joinQuery = " FROM {$table} as c  ";
	$extraWhere = ' 1=1 and c.id_cuenta_contable not in (select id_cuenta_contable from ppto_categoria_cuenta where id_descripcion='.$GLOBALS["id_categoria_cuenta"].') ';
}

require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
