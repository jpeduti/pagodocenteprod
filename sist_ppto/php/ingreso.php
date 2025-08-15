<?php
include_once('../DAL/ingreso.php');
include_once('../DAL/carrera.php');
$ingreso = new ingreso();
$carrera = new carrera();
$filtros="";
$id_ceco = "";
$id_version = "";

if(isset($_GET["id_ceco"]) || isset($_GET["id_version"])) {
	$id_ceco = $_GET["id_ceco"];
	if($id_ceco=='null'){
		$id_ceco=0;
	}
	$id_version = $_GET["id_version"];
	if($id_version=='null'){
		$id_version=0;
	}
	$filtros="";
	if($id_ceco==0){
		$filtros=$filtros." and i.id_ceco = '0'";
	}else{
		$filtros=$filtros." and i.id_ceco = '".$id_ceco."'";
	}
	if($id_version==0){
		$filtros=$filtros." and i.id_version = '0'";
	}else{
		$filtros=$filtros." and i.id_version = '".$id_version."'";
	}

}
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$ingreso->eliminar($id);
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
	$res=$ingreso->buscarId($id);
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
		//buscar carrera con id
		$res_carrera = $carrera->buscarId($id_carrera);
		$res_carrera=$res_carrera[0];
		$sede = $res_carrera["sede"];
		$jornada = $res_carrera["jornada"];
		//$modalidad = $res_carrera["modalidad"];
		$sede = $res_carrera["sede"];
		if($res_carrera["monto_arancel"]>0){
			$monto_total=$cantidad*($res_carrera["monto_arancel"]/2);
		}else{
			$monto_total=0;
		}
		//$monto_total=$cantidad*$res_carrera["monto_arancel"];
		if($res_carrera["monto_arancel_referencial"]>0){
			$monto_total_referencial=$cantidad_alumnos_gratuidad*($res_carrera["monto_arancel_referencial"]/2);
		}else{
			$monto_total_referencial=0;
		}
		//$monto_total_referencial=$cantidad_alumnos_gratuidad*$res_carrera["monto_arancel_referencial"];

		$total_valor_matricula=$cantidad*$res_carrera["valor_matricula_carrera"];
		$ingreso->setId_carrera($id_carrera);
		$ingreso->setCantidad($cantidad);
		$ingreso->setCantidad_gratuidad($cantidad_alumnos_gratuidad);
		$ingreso->setMonto_total($monto_total);
		$ingreso->setMonto_total_referencial($monto_total_referencial);
		$ingreso->setSede($sede);
		$ingreso->setId_version($id_version);
		$ingreso->setAno($ano);
		$ingreso->setPeriodo($periodo);
		$ingreso->setId_ceco($id_ceco);
		$ingreso->setTipo_alumno($tipo_alumno);
		$ingreso->setJornada($jornada);
		if($periodo==2){
			$ingreso->setValor_matricula(0);
		}else{
			$ingreso->setValor_matricula($total_valor_matricula);	
		}
		
		//$ingreso->setModalidad($modalidad);
		$ingreso->setUsuario_ingresa($_SESSION["id_usuario"]);
		$ingreso->setFecha_ingreso(date("Y-m-d"));
		$res=$ingreso->nuevo($ingreso);
		$id_ingreso=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$ingreso->setId_ingreso($id);
		$ingreso->setId_carrera($id_carrera);
		$ingreso->setCantidad($cantidad);
		$ingreso->setMonto_total($monto_total);
		$ingreso->setSede($sede);
		$ingreso->setJornada($jornada);
		$ingreso->setId_ceco($id_ceco);
		$ingreso->setModalidad($modalidad);
		$ingreso->setUsuario_ingresa($usuario_ingresa);
		$ingreso->setFecha_ingreso($fecha_ingreso);
		$res=$ingreso->modificar($ingreso);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$i = 0;
$table = 'ppto_ingreso';
$primaryKey = 'id_ingreso';
$columns = array(
	array( 'db' => 'nombre_ceco',  'dt' => $i++,
	'formatter' => function( $d, $row ) {
			return $row["codigo_ceco"]."-".$d;
		}, 'field' => 'nombre_ceco' ),
	array( 'db' => 'nombre_carrera',  'dt' => $i++, 'field' => 'nombre_carrera' ),
	array( 'db' => 'codigo_carrera',  'dt' => $i++, 'field' => 'codigo_carrera' ),
	array( 'db' => 'c.jornada',  'dt' => $i++, 'field' => 'jornada' ),
	array( 'db' => 'c.sede',  'dt' => $i++, 'field' => 'sede' ),

	array( 'db' => 'i.ano',  'dt' => $i++, 'field' => 'ano' ),
	array( 'db' => 'periodo',  'dt' => $i++, 'field' => 'periodo' ),
	array( 'db' => 'nombre_tipo_alumno',  'dt' => $i++, 'field' => 'nombre_tipo_alumno' ),

	array( 'db' => 'cantidad',  'dt' => $i++,
	'formatter' => function( $d, $row ) {
			return number_format($d,0,",",".");
		}, 'field' => 'cantidad' ),
	array( 'db' => 'cantidad_gratuidad',  'dt' => $i++,
	'formatter' => function( $d, $row ) {
			return number_format($d,0,",",".");
		}, 'field' => 'cantidad_gratuidad' ),
	array( 'db' => 'monto_total',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return '$'.number_format($d,0,",",".");
		}, 'field' => 'monto_total' ),
	array( 'db' => 'monto_total_referencial',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return '$'.number_format($d,0,",",".");
		}, 'field' => 'monto_total_referencial' ),
	array( 'db' => 'valor_matricula',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return '$'.number_format($d,0,",",".");
		}, 'field' => 'valor_matricula' ),
	array( 'db' => '1',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			return number_format($row["monto_total_referencial"]+$row["monto_total"],0,",",".");
		}, 'field' => '1' ),

	array( 'db' => 'id_ingreso','dt' => $i++,
		'formatter' => function( $d, $row ) {
			//$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.'</center>';
			return $d;
		}, 'field' => 'id_ingreso' ),
	array( 'db' => 'codigo_ceco',  'dt' => $i++,
	'formatter' => function( $d, $row ) {
			return $d;
		}, 'field' => 'codigo_ceco' ),
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
$joinQuery = " FROM {$table} as i inner join ppto_carrera as c on i.id_carrera = c.id_carrera left join ppto_tipo_alumno as tp on tp.id_tipo_alumno = i.tipo_alumno left join ppto_ceco as ceco on ceco.id_ceco = i.id_ceco ";
$extraWhere = ' 1=1 '.$filtros;
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>