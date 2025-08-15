<?php
error_reporting(0);
include_once("../DAL/presupuesto.php");
include_once("../DAL/descripcion.php");
include_once("../DAL/ceco.php");
include_once("../DAL/version.php");
$pre = new presupuesto();
$des = new descripcion();
$ver = new version();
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
		$anio = $_GET["anio"];
		$filtros="";
		/*if($id_ceco=='Todos'){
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
		*/
		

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
			$filtros=$filtros." and id_version = '".$id_version."'";
		}
		$filtros=$filtros." and (p.tipo='COPEX' or p.tipo='CAPEX' or p.tipo='copex' or p.tipo='capex') ";
		$filtros=$filtros." and p.id_proyecto in (select id_proyecto from ppto_proyecto where id_usuario = ".$_SESSION["id_usuario"]." )";


	}
}


//$lst_presupuesto=$pre->filtrarInforme($anio,$id_version,$lst_id_cecos);
$lst_presupuesto=$pre->filtrarInformeSede($filtros);
if(!isset($_GET["pdf"])){
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=Informe Sede.xls");
header('Content-Encoding: UTF-8');
header("Pragma: no-cache");

header("Expires: 0");
}

?>

<table>
	<tr>
		<th>ano</th>
		<th>version</th>
		<th>sede</th>
		<th>normales_sem_1</th>
		<th>gratuidad_sem_1</th>
		<th>total_alumnos_sem_1</th>
		<th>normales_sem_2</th>
		<th>gratuidad_sem_2</th>
		<th>total_alumnos_sem_2</th>
	</tr>

<?php
//print_r($lst_categoria);
foreach ($lst_presupuesto as $p) {
?>
<tr>
	<td><?php echo $p["ano"];?></td>
	<td><?php 
		$res = $ver->buscarId($p["id_version"]);
		echo $res[0]["descripcion"];
	?></td>
	<td><?php echo $p["sede"];?></td>
	<td><?php echo number_format($p["normales_sem_1"],0,",",".");?></td>
	<td><?php echo number_format($p["gratuidad_sem_1"],0,",",".");?></td>
	<td><?php echo number_format($p["total_alumnos_sem_1"],0,",",".");?></td>
	<td><?php echo number_format($p["normales_sem_2"],0,",",".");?></td>
	<td><?php echo number_format($p["gratuidad_sem_2"],0,",",".");?></td>
	<td><?php echo number_format($p["total_alumnos_sem_2"],0,",",".");?></td>
</tr>
<?php
}
?>
</table>