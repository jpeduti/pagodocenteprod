<?php
error_reporting(0);
include_once("../DAL/presupuesto.php");
include_once("../DAL/descripcion.php");
include_once("../DAL/ceco.php");
$pre = new presupuesto();
$des = new descripcion();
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


//$lst_presupuesto=$pre->filtrarInforme($anio,$id_version,$lst_id_cecos);
$lst_presupuesto=$pre->filtrarInforme($filtros);
if(!isset($_GET["pdf"])){
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-Disposition: filename=Presupuesto.xls");
header('Content-Encoding: UTF-8');
header("Pragma: no-cache");

header("Expires: 0");
}


//<!--<td></td><td>Cuenta Contable</td><td>Enero</td><td>Febrero</td><td>Marzo</td><td>Abril</td><td>Mayo</td><td>Junio</td><td>Julio</td><td>Agosto</td><td>Septiembre</td><td>Octubre</td><td>Noviembre</td><td>Diciembre</td><td>Ppto_2018</td>-->
?>

<table>
	<tr>
		<th>CECO</th>
		<th>Tipo</th>
		<th>Categoria</th>
		<th>Cuenta Contable</th>
		<th>Ene</th>
		<th>Feb</th>
		<th>Mar</th>
		<th>Abr</th>
		<th>May</th>
		<th>Jun</th>
		<th>Jul</th>
		<th>Ago</th>
		<th>Sep</th>
		<th>Oct</th>
		<th>Nov</th>
		<th>Dic</th>
		<th>Total</th>
		<th>Glosa</th>
		<th>Proyecto</th>
	</tr>

<?php
//print_r($lst_categoria);
foreach ($lst_presupuesto as $p) {
?>
<tr>
	<td><?php echo $p["codigo_ceco"]." - ".$p["nombre_ceco"];?></td>
	<td><?php echo $p["tipo"];?></td>
	<td><?php echo $p["nombre_descripcion"];?></td>
	<td><?php echo $p["codigo_cuenta_contable"]." - ".$p["nombre_cuenta_contable"];?></td>
	<td><?php echo number_format($p["ENERO"],0,",",".");?></td>
	<td><?php echo number_format($p["FEBRERO"],0,",",".");?></td>
	<td><?php echo number_format($p["MARZO"],0,",",".");?></td>
	<td><?php echo number_format($p["ABRIL"],0,",",".");?></td>
	<td><?php echo number_format($p["MAYO"],0,",",".");?></td>
	<td><?php echo number_format($p["JUNIO"],0,",",".");?></td>
	<td><?php echo number_format($p["JULIO"],0,",",".");?></td>
	<td><?php echo number_format($p["AGOSTO"],0,",",".");?></td>
	<td><?php echo number_format($p["SEPTIEMBRE"],0,",",".");?></td>
	<td><?php echo number_format($p["OCTUBRE"],0,",",".");?></td>
	<td><?php echo number_format($p["NOVIEMBRE"],0,",",".");?></td>
	<td><?php echo number_format($p["DICIEMBRE"],0,",",".");?></td>
	<td><?php echo number_format($p["ENERO"]+$p["FEBRERO"]+$p["MARZO"]+$p["ABRIL"]+$p["MAYO"]+$p["JUNIO"]+$p["JULIO"]+$p["AGOSTO"]+$p["SEPTIEMBRE"]+$p["OCTUBRE"]+$p["NOVIEMBRE"]+$p["DICIEMBRE"],0,",",".");?></td>
	<td><?php echo $p["glosa"];?></td>
	<td><?php echo $p["nombre"];?></td>
</tr>
<?php
}
?>
</table>