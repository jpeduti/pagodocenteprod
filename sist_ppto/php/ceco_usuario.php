<?php
include_once('../DAL/ceco_usuario.php');
include_once('../DAL/usuario.php');
$ceco_usuario = new ceco_usuario();
$usuario = new usuario();
$GLOBALS["id_usuario_ceco"]=0;
if(isset($_GET['id_usuario'])){
	$GLOBALS["id_usuario_ceco"]=$_GET['id_usuario'];
};

if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$ceco_usuario->eliminar($id);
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
	$res=$ceco_usuario->buscarId($id);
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
		$ceco_usuario->setId_ceco($id_ceco);
		$ceco_usuario->setId_usuario($id_usuario);
		$res=$ceco_usuario->nuevo($ceco_usuario);
		$id_ceco_usuario=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$ceco_usuario->setId_ceco_usuario($id);
		$ceco_usuario->setId_ceco($id_ceco);
		$ceco_usuario->setId_usuario($id_usuario);
		$res=$ceco_usuario->modificar($ceco_usuario);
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
	array( 'db' => 'id_ceco','dt' => 2,
		'formatter' => function( $d, $row ) {
			$usuario = new usuario();
			$res=$usuario->buscar_ceco($row["id_ceco"],$GLOBALS["id_usuario_ceco"]);
			if(sizeof($res)==1){
				$checked='checked="checked"';
			}else{
				$checked='';
			}
			$chk='<input  type="checkbox" '.$checked.' class="chk_ceco_usuario" data-id="'.$row["id_ceco"].'" value="">';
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
$joinQuery = " FROM {$table}";
$extraWhere = ' 1=1 ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
