<?php
include_once('../DAL/descripcion.php');
include_once('../DAL/proyecto.php');
$descripcion = new descripcion();
$proyecto = new proyecto();
$GLOBALS["id_proyecto"]=0;
if(isset($_GET['id_proyecto'])){
	$GLOBALS["id_proyecto"]=$_GET['id_proyecto'];
};
if(isset($_GET['asociada'])){
	$asociada=$_GET['asociada'];
}
if(isset($_GET['id_proyecto']) and isset($_GET['id_categoria'])){
	$id_categoria=$_GET['id_categoria'];
	$id_proyecto=$_GET['id_proyecto'];
	$res_buscar=$proyecto->buscar_categoria($id_proyecto,$id_categoria);
	if(sizeof($res_buscar)==0){
		$res=$proyecto->agregar_categoria($id_proyecto,$id_categoria);
	}else{
		$res=$proyecto->quitar_categoria($id_proyecto,$id_categoria);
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
		$descripcion->setCodigo_descripcion($codigo_descripcion);
		$descripcion->setNombre_descripcion($nombre_descripcion);
		$descripcion->setproyecto_descripcion($proyecto_descripcion);
		$descripcion->setVigencia_descripcion($vigencia_descripcion);
		$res=$descripcion->nuevo($descripcion);
		$id_categoria=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$descripcion->setid_categoria($id);
		$descripcion->setCodigo_descripcion($codigo_descripcion);
		$descripcion->setNombre_descripcion($nombre_descripcion);
		$descripcion->setproyecto_descripcion($proyecto_descripcion);
		$descripcion->setVigencia_descripcion($vigencia_descripcion);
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
	array( 'db' => 'id_descripcion','dt' => 2,
		'formatter' => function( $d, $row ) {
			$p = new proyecto();
			$res=$p->buscar_categoria($GLOBALS["id_proyecto"],$row["id_descripcion"]);

			if(sizeof($res)==1){
				$checked='checked="checked"';
			}else{
				$checked='';
			}
			$chk='<input  type="checkbox" '.$checked.' class="chk_descripcion" data-id="'.$row["id_descripcion"].'" value="">';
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
	$joinQuery = " FROM {$table} as c inner join ppto_tipo_categoria as tc on c.tipo_categoria = tc.id_tipo_categoria inner join ppto_proyecto_categoria as pc on c.id_descripcion=pc.id_categoria ";
	$extraWhere = ' 1=1 and pc.id_proyecto='.$GLOBALS["id_proyecto"].' ';
}else{
	$joinQuery = " FROM {$table} as c inner join ppto_tipo_categoria as tc on c.tipo_categoria = tc.id_tipo_categoria  ";
	$extraWhere = ' 1=1 and c.id_descripcion not in (select id_categoria from ppto_proyecto_categoria where id_proyecto='.$GLOBALS["id_proyecto"].') ';
}
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>