<?php
include_once('../DAL/ceco.php');
include_once('../DAL/descripcion.php');
$ceco = new ceco();
$descripcion = new descripcion();
$GLOBALS["id_ceco"]=0;
if(isset($_GET['id_ceco'])){
	$GLOBALS["id_ceco"]=$_GET['id_ceco'];
};
if(isset($_GET['asociada'])){
	$asociada=$_GET['asociada'];
}
if(isset($_GET['id_ceco']) and isset($_GET['id_categoria'])){
	$id_categoria=$_GET['id_categoria'];
	$id_ceco=$_GET['id_ceco'];
	$res_buscar=$ceco->buscar_categoria($id_ceco,$id_categoria);
	if(sizeof($res_buscar)==0){
		$res=$ceco->agregar_categoria($id_ceco,$id_categoria);
	}else{
		$res=$ceco->quitar_categoria($id_ceco,$id_categoria);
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
		$ceco->setDescripcion_ceco($descripcion_ceco);
		$ceco->setVigencia_ceco($vigencia_ceco);
		$res=$ceco->nuevo($ceco);
		$id_ceco=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$ceco->setId_ceco($id);
		$ceco->setCodigo_ceco($codigo_ceco);
		$ceco->setNombre_ceco($nombre_ceco);
		$ceco->setDescripcion_ceco($descripcion_ceco);
		$ceco->setVigencia_ceco($vigencia_ceco);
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
$table = 'ppto_descripcion';
$primaryKey = 'id_descripcion';
$columns = array(
	array( 'db' => 'nombre_descripcion',  'dt' => 0, 'field' => 'nombre_descripcion' ),
	array( 'db' => 'id_descripcion','dt' => 1,
		'formatter' => function( $d, $row ) {
			$ceco = new ceco();
			$res=$ceco->buscar_categoria($GLOBALS["id_ceco"],$row["id_descripcion"]);

			if(sizeof($res)==1){
				$checked='checked="checked"';
			}else{
				$checked='';
			}
			$chk='<input  type="checkbox" '.$checked.' class="chk_ceco" data-id="'.$row["id_descripcion"].'" value="">';
			$d='<center>'.$chk.'</center>';
			//$d=print_r($row,true);
			return $d;
		}, 'field' => 'id_descripcion' )
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);

if($asociada==0){
	$joinQuery = " FROM {$table} as cat inner join ppto_ceco_categoria as cc on cat.id_descripcion = cc.id_categoria ";
	$extraWhere = ' 1=1 and cc.id_ceco='.$GLOBALS["id_ceco"].' ';
}else{
	$joinQuery = " FROM {$table} as cat ";
	$extraWhere = ' 1=1 and cat.id_descripcion not in (select id_categoria from ppto_ceco_categoria where id_ceco='.$GLOBALS["id_ceco"].') ';
}
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
