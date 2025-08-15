<?php
include_once('../DAL/pp_nomina.php');
$pp_nomina = new pp_nomina();
$filtro='';
if(isset($_GET['fecha'])){
	$filtro=$filtro." and fecha_carga between '".$_GET['fecha']."' and '".$_GET['fecha_hasta']."' ";
}
if(isset($_GET['cambiar_estado'])){
	$id=$_GET['cambiar_estado'];
	$id_estado=$_GET['id_estado'];
	$res=$pp_nomina->cambiarEstado($id,$id_estado);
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
	$res=$pp_nomina->eliminar($id);
	if($res==1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
};
if(isset($_GET['liberar'])){
	$id=$_GET['liberar'];
	$res=$pp_nomina->cambiarEstado($id,'Liberada');
	if($res==1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
};
if(isset($_GET['cerrar'])){
	$id=$_GET['cerrar'];
	$res=$pp_nomina->cambiarEstado($id,'Cerrada');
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
	$res=$pp_nomina->buscarId($id);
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
		$pp_nomina->setNumero_nomina($numero_nomina);
		$pp_nomina->setDescripcion($descripcion);
		$pp_nomina->setFecha_carga($fecha_carga);
		$pp_nomina->setTipo_nomina($tipo_nomina);
		$pp_nomina->setMes_pago($mes_pago);
		$pp_nomina->setCant_registros($cant_registros);
		$pp_nomina->setTotal($total);
		$pp_nomina->setEstado_nomina($estado_nomina);
		$pp_nomina->setUsuario($usuario);
		$pp_nomina->setFecha_actualizacion($fecha_actualizacion);
		$res=$pp_nomina->nuevo($pp_nomina);
		$id_nomina=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$pp_nomina->setId_nomina($id_nomina);
		$pp_nomina->setNumero_nomina($numero_nomina);
		$pp_nomina->setDescripcion($descripcion);
		$pp_nomina->setFecha_carga($fecha_carga);
		$pp_nomina->setTipo_nomina($tipo_nomina);
		$pp_nomina->setMes_pago($mes_pago);
		$pp_nomina->setCant_registros($cant_registros);
		$pp_nomina->setTotal($total);
		$pp_nomina->setEstado_nomina($estado_nomina);
		$pp_nomina->setUsuario($usuario);
		$pp_nomina->setFecha_actualizacion($fecha_actualizacion);
		$res=$pp_nomina->modificar($pp_nomina);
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
$table = 'pp_nomina';
$primaryKey = 'id_nomina';
$columns = array(
	array( 'db' => 'numero_nomina',  'dt' => $i++, 'field' => 'numero_nomina' ),
	array( 'db' => 'descripcion',  'dt' => $i++, 'field' => 'descripcion' ),
	array( 'db' => 'fecha_carga',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return $d;
		}, 'field' => 'fecha_carga' ),
	array( 'db' => 'tipo_nomina',  'dt' => $i++, 'field' => 'tipo_nomina' ),
	array( 'db' => 'mes_pago',  'dt' => $i++, 'field' => 'mes_pago' ),
	array( 'db' => 'cant_registros',  'dt' => $i++, 'field' => 'cant_registros' ),
	array( 'db' => 'total',  'dt' => $i++, 'field' => 'total' ),
	array( 'db' => 'estado_nomina',  'dt' => $i++, 'field' => 'estado_nomina' ),
	array( 'db' => '1',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			$btn=$btn.' <a href="#" onclick="javascript:cambiar_estado('.$row["id_nomina"].',\'Cargada\');">Cargada</a>' ;
			$btn=$btn.' <a href="#" onclick="javascript:cambiar_estado('.$row["id_nomina"].',\'Liberada\');">Liberada</a>' ;
			$btn=$btn.' <a href="#" onclick="javascript:cambiar_estado('.$row["id_nomina"].',\'Cerrada\');">Cerrada</a>' ;
			return $btn;
		}, 'field' => '1' ),
	//array( 'db' => 'usuario',  'dt' => $i++, 'field' => 'usuario' ),
	array( 'db' => 'fecha_actualizacion',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return $d;
		}, 'field' => 'fecha_actualizacion' ),
	array( 'db' => 'id_nomina','dt' => $i++ ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar_detalle(\"".$d."\");'><img src='images/edit.png'/></button>";
			$exp="<button onClick='javascript:exportar_nomina(\"".$d."\");'>Exportar</button>";
			$d='<center>'.$editar.$exp.'</center>';
			return $d;
		}, 'field' => 'id_nomina' ),
	array( 'db' => 'id_nomina','dt' => $i++ ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$editar='';
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_nomina' )
);
$sql_details = array(
	'user' => cUsuario,
	'pass' => cPassword,
	'db'   => cBaseDatos,
	'host' => cServidor
);
$joinQuery = " FROM $table ";
$extraWhere = ' 1=1 ';//.$filtro;
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
