<?php
include_once('../DAL/ceco.php');
include_once('../DAL/presupuesto.php');
$presupuesto = new presupuesto();
$ceco = new ceco();
$filtros="";
$id_ceco = "";
$id_version = "";
$anio = "";
$tipo_presupuesto=0;
if(isset($_GET["tipo_presupuesto"])){
	$tipo_presupuesto=$_GET["tipo_presupuesto"];
	if($tipo_presupuesto=='null'){
		$tipo_presupuesto=0;
	}

}
if($tipo_presupuesto==0){
	if(isset($_GET["id_ceco"]) || isset($_GET["id_version"])) {
		$id_ceco = $_GET["id_ceco"];
		if($id_ceco=='null'){
			$id_ceco=0;
		}
		$id_version = $_GET["id_version"];
		if($id_version=='null'){
			$id_version=0;
		}
		//$anio = $_GET["anio"];
		$filtros="";

		/*
		if($id_ceco=='Todos'){
			$lst_ceco_usuario = $ceco->getByUsuarioCecoCategoria($_SESSION["id_usuario"]);
			$lst_id_cecos="";
			if(!isset($_SESSION["lst_cecos_usuario"])){
				$lst_ceco_usuario = $ceco->getByUsuarioCecoCategoria($_SESSION["id_usuario"]);
				$_SESSION["lst_cecos_usuario"]=$lst_ceco_usuario;
			}
			foreach($_SESSION["lst_cecos_usuario"] as $c){
				$lst_id_cecos = $lst_id_cecos.$c["id_ceco"].",";

			}
			$lst_id_cecos = rtrim($lst_id_cecos,",");
			if($lst_id_cecos==''){
				$lst_id_cecos=0;
			}
			$filtros=$filtros." and id_ceco in (".$lst_id_cecos.")";
		}else{
			if($id_ceco==0){
				$filtros=$filtros." and id_ceco = '".$id_ceco."'";
			}else{
				$filtros=$filtros." and id_ceco = '".$id_ceco."'";
			}
		}*/

		

		if($id_version==0){
			//$filtros=$filtros." and p.id_version = '".$id_version."'";
		}else{
			$filtros=$filtros." and id_version = '".$id_version."'";
		}

	}
}

if($tipo_presupuesto==1){
	if(isset($_GET["id_ceco"]) || isset($_GET["id_version"])) {
		$id_ceco = $_GET["id_ceco"];
		if($id_ceco=='null'){
			$id_ceco=0;
		}
		$id_version = $_GET["id_version"];
		if($id_version=='null'){
			$id_version=0;
		}
		//$anio = $_GET["anio"];
		$filtros="";
		if($id_ceco=='Todos'){
			$lst_ceco_usuario = $ceco->getByUsuarioCecoCategoria($_SESSION["id_usuario"]);
			$lst_id_cecos="";
			if(!isset($_SESSION["lst_cecos_usuario"])){
				$lst_ceco_usuario = $ceco->getByUsuarioCecoCategoria($_SESSION["id_usuario"]);
				$_SESSION["lst_cecos_usuario"]=$lst_ceco_usuario;
			}
			foreach($_SESSION["lst_cecos_usuario"] as $c){
				$lst_id_cecos = $lst_id_cecos.$c["id_ceco"].",";

			}
			$lst_id_cecos = rtrim($lst_id_cecos,",");
			if($lst_id_cecos==''){
				$lst_id_cecos=0;
			}
			$filtros=$filtros." and p.id_ceco in (".$lst_id_cecos.")";
		}else{
			if($id_ceco==0){
				$filtros=$filtros." and p.id_ceco = '".$id_ceco."'";
			}else{
				$filtros=$filtros." and p.id_ceco = '".$id_ceco."'";
			}
		}
		if($id_version==0){
			$filtros=$filtros." and p.id_version = '".$id_version."'";
		}else{
			$filtros=$filtros." and p.id_version = '".$id_version."'";
		}
		$filtros=$filtros." and (p.tipo='OPEX' or p.tipo='opex') ";

	}
}
if($tipo_presupuesto==2){
	if(isset($_GET["id_ceco"]) || isset($_GET["id_version"])) {
		$id_ceco = $_GET["id_ceco"];
		if($id_ceco=='null'){
			$id_ceco=0;
		}
		$id_version = $_GET["id_version"];
		if($id_version=='null'){
			$id_version=0;
		}
		//$anio = $_GET["anio"];
		$filtros="";
		if($id_ceco=='Todos'){
			$lst_ceco_usuario = $ceco->getByUsuarioCecoCategoria($_SESSION["id_usuario"]);
			$lst_id_cecos="";
			if(!isset($_SESSION["lst_cecos_usuario"])){
				$lst_ceco_usuario = $ceco->getByUsuarioCecoCategoria($_SESSION["id_usuario"]);
				$_SESSION["lst_cecos_usuario"]=$lst_ceco_usuario;
			}
			foreach($_SESSION["lst_cecos_usuario"] as $c){
				$lst_id_cecos = $lst_id_cecos.$c["id_ceco"].",";

			}
			$lst_id_cecos = rtrim($lst_id_cecos,",");
			if($lst_id_cecos==''){
				$lst_id_cecos=0;
			}
			$filtros=$filtros." and p.id_ceco in (".$lst_id_cecos.")";
		}else{
			if($id_ceco==0){
				$filtros=$filtros." and p.id_ceco = '".$id_ceco."'";
			}else{
				$filtros=$filtros." and p.id_ceco = '".$id_ceco."'";
			}
		}
		if($id_version==0){
			//$filtros=$filtros." and p.id_version = '".$id_version."'";
		}else{
			$filtros=$filtros." and p.id_version = '".$id_version."'";
		}
		$filtros=$filtros." and (p.tipo='OPEX' or p.tipo='opex') ";
		$filtros="".$filtros." or (";

	}
	if(isset($_GET["id_version"])) {
		$id_version = $_GET["id_version"];
		
		if($id_version==0){
			//$filtros=$filtros." p.id_version = '".$id_version."'";
		}else{
			$filtros=$filtros." p.id_version = '".$id_version."'";
		}
		$filtros=$filtros." and (p.tipo='COPEX' or p.tipo='CAPEX' or p.tipo='copex' or p.tipo='capex') ";
		$filtros=$filtros." and p.id_proyecto in (select id_proyecto from ppto_proyecto where id_usuario = ".$_SESSION["id_usuario"]." ))";

	}
}
if($tipo_presupuesto==3){
	if(isset($_GET["id_version"])) {
		$id_version = $_GET["id_version"];
		if($id_version=='null'){
			$id_version=0;
		}
		
		if($id_version==0){
			//$filtros=$filtros." and p.id_version = '".$id_version."'";
		}else{
			$filtros=$filtros." and p.id_version = '".$id_version."'";
		}
		$filtros=$filtros." and (p.tipo='COPEX' or p.tipo='CAPEX' or p.tipo='copex' or p.tipo='capex') ";
		$filtros=$filtros." and p.id_proyecto in (select id_proyecto from ppto_proyecto where id_usuario = ".$_SESSION["id_usuario"]." )";


	}
}
//$table = 'ppto_presupuesto';
$table = 'PPTO_VW_INGRESOS_POR_CARRERAS';
$i=0;
$primaryKey = 'ANO';
$columns = array(
	array( 'db' => 'ANO',  'dt' => $i++, 'field' => 'ANO' ),
	array( 'db' => 'SEDE',  'dt' => $i++, 'field' => 'SEDE' ),
	array( 'db' => 'CODIGO_CECO',  'dt' => $i++, 'field' => 'CODIGO_CECO' ),
	array( 'db' => 'CECO',  'dt' => $i++, 'field' => 'CECO' ),
	array( 'db' => 'JORNADA',  'dt' => $i++, 'field' => 'JORNADA' ),
	array( 'db' => 'ANTIGUO_normales_sem_1',  'dt' => $i++, 'field' => 'ANTIGUO_normales_sem_1' ),
	array( 'db' => 'ANTIGUO_gratuidad_sem_1',  'dt' => $i++, 'field' => 'ANTIGUO_gratuidad_sem_1' ),
	array( 'db' => 'NUEVO_normales_sem_1',  'dt' => $i++, 'field' => 'NUEVO_normales_sem_1' ),
	array( 'db' => 'NUEVO_gratuidad_sem_1',  'dt' => $i++, 'field' => 'NUEVO_gratuidad_sem_1' ),
	array( 'db' => 'CONTINUIDAD_normales_sem_1',  'dt' => $i++, 'field' => 'CONTINUIDAD_normales_sem_1' ),
	array( 'db' => 'CONTINUIDAD_gratuidad_sem_1',  'dt' => $i++, 'field' => 'CONTINUIDAD_gratuidad_sem_1' ),
	array( 'db' => 'ANTIGUO_normales_sem_2',  'dt' => $i++, 'field' => 'ANTIGUO_normales_sem_2' ),
	array( 'db' => 'ANTIGUO_gratuidad_sem_2',  'dt' => $i++, 'field' => 'ANTIGUO_gratuidad_sem_2' ),
	array( 'db' => 'NUEVO_normales_sem_2',  'dt' => $i++, 'field' => 'NUEVO_normales_sem_2' ),
	array( 'db' => 'NUEVO_gratuidad_sem_2',  'dt' => $i++, 'field' => 'NUEVO_gratuidad_sem_2' ),
	array( 'db' => 'NUEVO_gratuidad_sem_2',  'dt' => $i++, 'field' => 'CONTINUIDAD_normales_sem_2' ),
	array( 'db' => 'CONTINUIDAD_gratuidad_sem_2',  'dt' => $i++, 'field' => 'CONTINUIDAD_gratuidad_sem_2' )

	/*
	array( 'db' => 'nombre_ceco',  'dt' => 0,
		'formatter' => function( $d, $row ) {
			return $row["codigo_ceco"]."-".$d;
		}, 'field' => 'nombre_ceco' ),
	array( 'db' => 'tipo',  'dt' => 1,
		'formatter' => function( $d, $row ) {
			return $d;
		}, 'field' => 'tipo' ),
	array( 'db' => 'nombre_descripcion',  'dt' => 2,
		'formatter' => function( $d, $row ) {
			return $d;
		}, 'field' => 'nombre_descripcion' ),
	array( 'db' => 'nombre_cuenta_contable',  'dt' => 3,
		'formatter' => function( $d, $row ) {
			return $row["codigo_cuenta_contable"]."-".$d;
		}, 'field' => 'nombre_cuenta_contable' ),
	array( 'db' => 'enero',  'dt' => 4,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'enero' ),
	array( 'db' => 'febrero',  'dt' => 5,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'febrero' ),
	array( 'db' => 'marzo',  'dt' => 6,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'marzo' ),
	array( 'db' => 'abril',  'dt' => 7,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'abril' ),
	array( 'db' => 'mayo',  'dt' => 8,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'mayo' ),
	array( 'db' => 'junio',  'dt' => 9,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'junio' ),
	array( 'db' => 'julio',  'dt' => 10,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'julio' ),
	array( 'db' => 'agosto',  'dt' => 11,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'agosto' ),
	array( 'db' => 'septiembre',  'dt' => 12,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'septiembre' ),
	array( 'db' => 'octubre',  'dt' => 13,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'octubre' ),
	array( 'db' => 'noviembre',  'dt' => 14,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'noviembre' ),
	array( 'db' => 'diciembre',  'dt' => 15,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'diciembre' ),
	array( 'db' => 'enero + febrero + marzo + abril + mayo + junio + julio + agosto + septiembre + octubre + noviembre + diciembre',   'dt' => 16,
		'formatter' => function( $d, $row ) {
			return number_format($d,0,",",".");
		}),
	array( 'db' => 'pro.nombre',  'dt' => 17,
		'formatter' => function( $d, $row ) {
			return $row["nombre"];//print_r($row,true);
		}, 'field' => 'pro.nombre' ),
	array( 'db' => 'codigo_cuenta_contable',  'dt' => 18, 'field' => 'codigo_cuenta_contable' ),
	array( 'db' => 'codigo_ceco',  'dt' => 19, 'field' => 'codigo_ceco' )*/
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
//$joinQuery = " FROM {$table} as p inner join ppto_cuenta_contable as c on p.id_cuenta = c.id_cuenta_contable inner join ppto_ceco as ceco on ceco.id_ceco = p.id_ceco inner join ppto_descripcion as cat on cat.id_descripcion = p.id_descripcion left join ppto_proyecto as pro on pro.id_proyecto = p.id_proyecto";
$joinQuery = " FROM {$table}";
$extraWhere = ' 1=1 '.$filtros;

//echo $joinQuery.$extraWhere;exit;

require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>

