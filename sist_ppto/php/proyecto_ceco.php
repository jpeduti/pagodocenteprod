<?php
include_once('../DAL/ceco.php');
include_once('../DAL/proyecto.php');
$ceco = new ceco();
$proyecto = new proyecto();
$GLOBALS["id_proyecto"]=0;
if(isset($_GET['id_proyecto'])){
	$GLOBALS["id_proyecto"]=$_GET['id_proyecto'];
};
if(isset($_GET['asociada'])){
	$asociada=$_GET['asociada'];
}
if(isset($_GET['id_proyecto']) and isset($_GET['id_ceco'])){
	$id_ceco=$_GET['id_ceco'];
	$id_proyecto=$_GET['id_proyecto'];
	$res_buscar=$proyecto->buscar_ceco($id_proyecto,$id_ceco);
	if(sizeof($res_buscar)==0){
		$res=$proyecto->agregar_ceco($id_proyecto,$id_ceco);
	}else{
		$res=$proyecto->quitar_ceco($id_proyecto,$id_ceco);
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
		$ceco->setproyecto_ceco($proyecto_ceco);
		$ceco->setVigencia_ceco($vigencia_ceco);
		$res=$ceco->nuevo($ceco);
		$id_ceco=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$ceco->setId_ceco($id);
		$ceco->setCodigo_ceco($codigo_ceco);
		$ceco->setNombre_ceco($nombre_ceco);
		$ceco->setproyecto_ceco($proyecto_ceco);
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
$table = 'ppto_ceco';
$primaryKey = 'c.id_ceco';
$columns = array(
	array( 'db' => 'codigo_ceco',  'dt' => 0, 'field' => 'codigo_ceco' ),
	array( 'db' => 'nombre_ceco',  'dt' => 1, 'field' => 'nombre_ceco' ),
	array( 'db' => 'c.id_ceco','dt' => 2,
		'formatter' => function( $d, $row ) {
			$p = new proyecto();
			$res=$p->buscar_ceco($GLOBALS["id_proyecto"],$row["id_ceco"]);

			if(sizeof($res)==1){
				$checked='checked="checked"';
			}else{
				$checked='';
			}
			$chk='<input  type="checkbox" '.$checked.' class="chk_ceco" data-id="'.$row["id_ceco"].'" value="">';
			$d='<center>'.$chk.'</center>';
			//$d=print_r($row,true);
			return $d;
		}, 'field' => 'id_ceco' )
);

$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);

if($asociada==0){
	$joinQuery = " FROM {$table} as c inner join ppto_proyecto_ceco as pc on c.id_ceco=pc.id_ceco ";
	$extraWhere = ' 1=1 and pc.id_proyecto='.$GLOBALS["id_proyecto"].' ';
}else{
	$joinQuery = " FROM {$table} as c  ";
	$extraWhere = ' 1=1 and c.id_ceco not in (select id_ceco from ppto_proyecto_ceco where id_proyecto='.$GLOBALS["id_proyecto"].') ';
}

require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
