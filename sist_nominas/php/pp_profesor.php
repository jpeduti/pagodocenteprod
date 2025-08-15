<?php
include_once('../DAL/pp_profesor.php');
include_once('../DAL/pp_banco.php');
$pp_profesor = new pp_profesor();
$pp_banco = new pp_banco();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$pp_profesor->eliminar($id);
	if($res==1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
};
if(isset($_GET['buscar_rut'])){
	$rut=$_GET['buscar_rut'];
	$res=$pp_profesor->buscarRutLike($rut);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['modificar'])){
	$id=$_GET['modificar'];
	$res=$pp_profesor->buscarId($id);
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
		$pp_profesor->setRut($rut);
		$pp_profesor->setNombre($nombre);
		$pp_profesor->setPaterno($paterno);
		$pp_profesor->setMaterno($materno);
		$pp_profesor->setId_banco($id_banco);
		$pp_profesor->setCta_banco($cta_banco);
		$pp_profesor->setClave_umas('');
		//$pp_profesor->setFecha_actualizacion(date("Y-m-d H:i:s"));
		$pp_profesor->setFecha_actualizacion(NULL);
		$pp_profesor->setUsuario($_SESSION["id_usuario"]);
		$pp_profesor->setVigente(1);
		$res=$pp_profesor->nuevo($pp_profesor);
		$id_pp_profesor=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$pp_profesor->setId_profesor($id);
		$pp_profesor->setRut($rut);
		$pp_profesor->setNombre($nombre);
		$pp_profesor->setPaterno($paterno);
		$pp_profesor->setMaterno($materno);
		$pp_profesor->setId_banco($id_banco);
		$pp_profesor->setCta_banco($cta_banco);
		// $pp_profesor->setClave_umas($clave_umas);
		//$pp_profesor->setFecha_actualizacion(date("Y-m-d H:i:s"));
		$pp_profesor->setFecha_actualizacion(NULL);
		$pp_profesor->setUsuario($_SESSION["id_usuario"]);
		$res=$pp_profesor->modificar($pp_profesor);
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
$table = 'pp_profesor';
$primaryKey = 'id_profesor';
$columns = array(
	array( 'db' => 'rut',  'dt' => $i++, 'field' => 'rut' ),
	array( 'db' => 'nombre',  'dt' => $i++, 'field' => 'nombre' ),
	array( 'db' => 'paterno',  'dt' => $i++, 'field' => 'paterno' ),
	array( 'db' => 'materno',  'dt' => $i++, 'field' => 'materno' ),
	array( 'db' => 'id_banco',  'dt' => $i++,
		'formatter' => function( $d, $row ) use($pp_banco) {
			$res = $pp_banco->buscarId($d);
			$d=$res[0]["nombre_banco"];
			return $d;
		}, 'field' => 'id_banco' ),
	array( 'db' => 'cta_banco',  'dt' => $i++, 'field' => 'cta_banco' ),
	//array( 'db' => 'clve_umas',  'dt' => $i++, 'field' => 'clave_umas' ),
	//array( 'db' => 'fecha_actualizacion',  'dt' => $i++, 'field' => 'fecha_actualizacion' ),
	//array( 'db' => 'usuario',  'dt' => $i++, 'field' => 'usuario' ),
	array( 'db' => 'id_profesor','dt' => $i++ ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_profesor' )
);
$sql_details = array(
	'user' => cUsuario,
	'pass' => cPassword,
	'db'   => cBaseDatos,
	'host' => cServidor
);
$joinQuery = " FROM $table ";
$extraWhere = ' 1=1 and (vigente <> 0 or vigente is null) ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
