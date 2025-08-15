<?php
include_once('../DAL/pp_banco.php');
$pp_banco = new pp_banco();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$pp_banco->eliminar($id);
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
	$res=$pp_banco->buscarId($id);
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
		$pp_banco->setNombre_banco($nombre_banco);
		$pp_banco->setCodigo_banco($codigo_banco);
		$res=$pp_banco->nuevo($pp_banco);
		$id_pp_banco=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$pp_banco->setId_banco($id);
		$pp_banco->setNombre_banco($nombre_banco);
		$pp_banco->setCodigo_banco($codigo_banco);
		$res=$pp_banco->modificar($pp_banco);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$i=0;
$table = 'pp_banco';
$primaryKey = 'id_banco';
$columns = array(
	array( 'db' => 'nombre_banco',  'dt' => $i++, 'field' => 'nombre_banco' ),
	array( 'db' => 'codigo_banco',  'dt' => $i++, 'field' => 'codigo_banco' ),
	array( 'db' => 'id_banco','dt' => $i++ ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_banco' )
);
$sql_details = array(
	'user' => cUsuario,
	'pass' => cPassword,
	'db'   => cBaseDatos,
	'host' => cServidor
);
$joinQuery = " FROM $table ";
$extraWhere = ' 1=1 ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
