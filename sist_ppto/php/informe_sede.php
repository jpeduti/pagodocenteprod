<?php
include_once('../DAL/ceco.php');
include_once('../DAL/presupuesto.php');
include_once('../DAL/version.php');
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
$table = 'PPTO_VW_INFORME_SEDE';
$i=0;
$primaryKey = 'ANO';
$columns = array(
	array( 'db' => 'ano',  'dt' => $i++, 'field' => 'ano' ),
	array( 'db' => 'id_version',  'dt' => $i++,
		'formatter' => function( $d, $row ) {
			$ver = new version();
			$res = $ver->buscarId($d);
			$d=$res[0]["descripcion"];
			return $d;
		}, 'field' => 'id_version' ),
	array( 'db' => 'sede',  'dt' => $i++, 'field' => 'sede' ),
	array( 'db' => 'normales_sem_1',  'dt' => $i++, 'field' => 'normales_sem_1' ),
	array( 'db' => 'gratuidad_sem_1',  'dt' => $i++, 'field' => 'gratuidad_sem_1' ),
	array( 'db' => 'total_alumnos_sem_1',  'dt' => $i++, 'field' => 'total_alumnos_sem_1' ),
	array( 'db' => 'normales_sem_2',  'dt' => $i++, 'field' => 'normales_sem_2' ),
	array( 'db' => 'gratuidad_sem_2',  'dt' => $i++, 'field' => 'gratuidad_sem_2' ),
	array( 'db' => 'total_alumnos_sem_2',  'dt' => $i++, 'field' => 'total_alumnos_sem_2' )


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

