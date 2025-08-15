<?php
include_once('../DAL/pp_boleta.php');
include_once('../DAL/pp_profesor.php');
include_once('../DAL/pp_nomina_detalle.php');
include_once('../DAL/pp_nomina.php');
$pp_boleta = new pp_boleta();
$pp_nomina = new pp_nomina();
$pp_nomina_detalle = new pp_nomina_detalle();
$pp_profesor =new pp_profesor();
if(isset($_GET['ingresar_boleta'])){
	$id_nomina=$_GET['ingresar_boleta'];
	$res_nomina = $pp_nomina->buscarIdMd5($id_nomina);
	$res_nomina=$res_nomina[0];
	$rut = $_GET['rut'];
	$total = $_GET['total'];
	$imp = $_GET['imp'];
	$id_nomina = $res_nomina["id_nomina"];

	if($imp=='13'){
		//$imp=0.8775;
		//$imp=0.87;
		$imp=0.8625;
	}
	if($imp=='16'){
		//$imp=0.84;
		$imp=0.8425;
	}

	$liquido = $total * $imp;


	$con_sin_impuesto=1;
	if($imp==0){
		$liquido=$total;
		$con_sin_impuesto=0;
	}
	$pp_boleta->setId_nomina($id_nomina);
	$pp_boleta->setFecha_boleta(date("d-m-Y"));
	$pp_boleta->setNumero_boleta(0);
	$pp_boleta->setTotal($total);
	$pp_boleta->setImpuesto($imp);
	$pp_boleta->setLiquido($liquido);
	$pp_boleta->setCon_sin_impuesto($con_sin_impuesto);
	$pp_boleta->setEstado_boleta('Ingresada');
	$pp_boleta->setUsuario(1);
	$pp_boleta->setFecha_actualizacion(date("d-m-Y H:i:s"));
	$res=$pp_boleta->nuevo($pp_boleta);
	$id_boleta=$res;

	//update
	$res=$pp_nomina_detalle->actualizarBoleta($id_nomina,$id_boleta,$rut);

	if($res==1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
};
if(isset($_GET['eliminar_boleta'])){
	$id_nomina=$_GET['eliminar_boleta'];
	$rut = $_GET['rut'];
	$res_detalle_nomina = $pp_nomina_detalle->buscarIdNominaRut($id_nomina,$rut);
	$res_detalle_nomina = $res_detalle_nomina[0];

	$id_boleta = $res_detalle_nomina["id_boleta"];

	$res=$pp_boleta->eliminar($id_boleta);
	$res=$pp_nomina_detalle->actualizarBoleta($id_nomina,0,$rut);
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
	$res=$pp_boleta->eliminar($id);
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
	$res=$pp_boleta->buscarId($id);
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
		$pp_boleta->setId_nomina($id_nomina);
		$pp_boleta->setFecha_boleta($fecha_boleta);
		$pp_boleta->setNumero_boleta($numero_boleta);
		$pp_boleta->setTotal($total);
		$pp_boleta->setImpuesto($impuesto);
		$pp_boleta->setLiquido($liquido);
		$pp_boleta->setCon_sin_impuesto($con_sin_impuesto);
		$pp_boleta->setEstado_boleta('Ingresada');
		$pp_boleta->setUsuario(1);
		$pp_boleta->setFecha_actualizacion(date("d-m-Y H:i:s"));
		$res=$pp_boleta->nuevo($pp_boleta);
		$id_boleta=$res;

		//update
		$res=$pp_nomina_detalle->actualizarBoleta($id_nomina,$id_boleta,$rut);
		$data=array('success'=>true,'res'=>$res);
	}else{
		$pp_boleta->setId_boleta($id_boleta);
		$pp_boleta->setId_nomina($id_nomina);
		$pp_boleta->setFecha_boleta($fecha_boleta);
		$pp_boleta->setNumero_boleta($numero_boleta);
		$pp_boleta->setTotal($total);
		$pp_boleta->setImpuesto($impuesto);
		$pp_boleta->setLiquido($liquido);
		$pp_boleta->setCon_sin_impuesto($con_sin_impuesto);
		$pp_boleta->setEstado_boleta($estado_boleta);
		$pp_boleta->setUsuario($usuario);
		$pp_boleta->setFecha_actualizacion($fecha_actualizacion);
		$res=$pp_boleta->modificar($pp_boleta);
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
$table = 'pp_boleta';
$primaryKey = 'id_boleta';
$columns = array(
	array( 'db' => 'rut','dt' => $i++ ,
		'formatter' => function( $d, $row ) use($pp_profesor) {
			$res=$pp_profesor->buscarRut($d);
			$d=$d.' '.$res[0]['nombre'].' '.$res[0]['paterno'].' '.$res[0]['materno'];
			return $d;
		}, 'field' => 'rut' ),
	array( 'db' => 'id_nomina',  'dt' => $i++, 'field' => 'id_nomina' ),
	/*
	array( 'db' => 'fecha_boleta',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			$d=date("d-m-Y",strtotime($d));
			return $d;
		}, 'field' => 'fecha_boleta' ),
		*/
	array( 'db' => 'fecha_actualizacion',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			$d=date("d-m-Y H:i",strtotime($d));
			return $d;
		}, 'field' => 'fecha_actualizacion' ),
	array( 'db' => 'numero_boleta',  'dt' => $i++, 'field' => 'numero_boleta' ),
	array( 'db' => 'total',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			$d=number_format($d,0,',','.');
			return $d;
		}, 'field' => 'total' ),
	array( 'db' => 'impuesto',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			$d=number_format($d,0,',','.');
			return $d;
		}, 'field' => 'impuesto' ),
	array( 'db' => 'liquido',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			$d=number_format($d,0,',','.');
			return $d;
		}, 'field' => 'liquido' ),
	//array( 'db' => 'con_sin_impuesto',  'dt' => $i++, 'field' => 'con_sin_impuesto' ),
	array( 'db' => 'ruta_boleta',  'dt' => $i++,
		'formatter' => function( $d, $row ) use($pp_profesor) {
			$d='<a href="docentes/php/boletas/'.$row['rut'].'/'.$d.'">'.$d."</a";
			return $d;
		}, 'field' => 'ruta_boleta' ),
	array( 'db' => 'ruta_xml',  'dt' => $i++,
		'formatter' => function( $d, $row ) use($pp_profesor) {
			$d='<a href="docentes/php/boletas/'.$row['rut'].'/'.$d.'">'.$d."</a";
			return $d;
		},  'field' => 'ruta_xml' ),
	array( 'db' => 'estado_boleta',  'dt' => $i++, 'field' => 'estado_boleta' ),
	//array( 'db' => 'usuario',  'dt' => $i++, 'field' => 'usuario' ),
	//array( 'db' => 'fecha_actualizacion',  'dt' => $i++, 'field' => 'fecha_actualizacion' ),
	array( 'db' => 'id_boleta','dt' => $i++ ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$sel="<button onClick='javascript:ingresar_boleta(\"".$row['id_nomina']."\",\"".$row['rut']."\",\"".$d."\");'><img src='images/sel.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.' '.$sel.'</center>';
			return $d;
		}, 'field' => 'id_boleta' )
);
$sql_details = array(
	'user' => cUsuario,
	'pass' => cPassword,
	'db'   => cBaseDatos,
	'host' => cServidor
);
$joinQuery = " FROM $table ";
$extraWhere = ' 1=1 and rut is not null ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>

