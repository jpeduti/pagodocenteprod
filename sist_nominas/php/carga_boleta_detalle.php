<?php
include_once('../DAL/pp_boleta.php');
$pp_boleta = new pp_boleta();
$filtro='';
if(isset($_GET['id_nomina'])){
	$filtro=' and id_nomina='.$_GET['id_nomina'];

}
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
		$pp_boleta->setEstado_boleta($estado_boleta);
		$pp_boleta->setUsuario($usuario);
		$pp_boleta->setFecha_actualizacion($fecha_actualizacion);
		$res=$pp_boleta->nuevo($pp_boleta);
		$id_pp_boleta=$res;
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
$table = 'vw_pp_boleta_detalle';
$primaryKey = 'id_nomina';
$columns = array(
	array( 'db' => 'rut',  'dt' => $i++, 'field' => 'rut' ),
	array( 'db' => 'nombres',  'dt' => $i++, 'field' => 'nombres' ),
	array( 'db' => 'ap_paterno',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return $d.' '.$row["ap_materno"];
		}, 'field' => 'ap_paterno' ),
	array( 'db' => 'total_a_pagar',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return number_format($d,0,",",".");
		}, 'field' => 'total_a_pagar' ),
	array( 'db' => 'fecha_boleta',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			if($d==''){
				$d='';
			}else{
				$d=date("d/m/Y",strtotime($d));
			}
			return $d;
		}, 'field' => 'fecha_boleta' ),
	array( 'db' => 'numero_boleta',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return number_format($d,0,",",".");
		}, 'field' => 'numero_boleta' ),
	array( 'db' => 'monto_boleta',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return number_format($d,0,",",".");
		}, 'field' => 'monto_boleta' ),
	array( 'db' => 'impuesto',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return number_format($d,0,",",".");
		}, 'field' => 'impuesto' ),
	array( 'db' => 'liquido',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return number_format($d,0,",",".");
		}, 'field' => 'liquido' ),
	array( 'db' => 'estado_boleta',  'dt' => $i++, 'field' => 'estado_boleta' ),
	array( 'db' => 'id_boleta','dt' => $i++ ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$sel="<button onClick='javascript:seleccionar_docente_ingreso(\"".$row["rut"]."\",\"".$row["total_a_pagar"]."\");'><img src='images/sel.png'/></button>";
			$editar='';
			if($row["estado_boleta"]=='Ingresada'){
				$sel="<button onClick='javascript:eliminar_boleta(\"".$row["rut"]."\");'><img src='images/del.png'/></button>";
			}
			$links="
			<button onClick='javascript:seleccionar_docente(\"".$row["rut"]."\",\"".$row["total_a_pagar"]."\",\"".'0'."\");' class='success'>S.R.</button> 
			<button onClick='javascript:seleccionar_docente(\"".$row["rut"]."\",\"".$row["total_a_pagar"]."\",\"".'13'."\");'class='success'>13</button> 
			<button onClick='javascript:seleccionar_docente(\"".$row["rut"]."\",\"".$row["total_a_pagar"]."\",\"".'16'."\");'class='success'>16</button>";

			$d='<center>'.$editar.' '.$sel.'</center>';
			$d=$links.$sel;
			return $d;
		}, 'field' => 'id_boleta' ),
	array( 'db' => 'ap_materno',  'dt' => $i++, 'field' => 'ap_materno' )
);
$sql_details = array(
	'user' => cUsuario,
	'pass' => cPassword,
	'db'   => cBaseDatos,
	'host' => cServidor
);
$joinQuery = " FROM $table ";
$extraWhere = ' 1=1 '.$filtro;
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
