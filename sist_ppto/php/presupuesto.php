<?php
include_once('../DAL/presupuesto.php');
include_once('../DAL/version.php');
include_once('../DAL/cuenta_contable.php');
include_once('../DAL/ceco.php');
include_once('../DAL/proyecto.php');
include_once('../DAL/descripcion.php');
$presupuesto = new presupuesto();
$version = new version();
$cuenta_contable = new cuenta_contable();
$ceco = new ceco();
$id_usuario = $_SESSION["id_usuario"];
//separar por comas CECOS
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
$filtros="";
$id_ceco = "";
$id_version = "";
$id_categoria = "";
$anio = "";




if(isset($_GET["id_ceco"]) && isset($_GET["id_cuenta"]) && isset($_GET["ano"]) && isset($_GET["getForecast"])) {
	$ano = $_GET["ano"];
	$id_cuenta = $_GET["id_cuenta"];
	$id_ceco = $_GET["id_ceco"];

	$res = $presupuesto->traerForeCast($id_ceco,$id_cuenta,$ano);
	if(sizeof($res)>0){
		$data=array('success'=>true,'res'=>$res,'totalForecast'=>'$'.number_format($res[0]["total"],0,",","."),'tForecast'=>$res[0]["total"]);
	}else{
		$data=array('success'=>true,'res'=>$res,'totalForecast'=>'$'.'0','tForecast'=>0);
	}
	echo json_encode($data);
	exit;

}
if(isset($_GET["id_ceco"]) || isset($_GET["id_version"]) || isset($_GET["id_categoria"])) {
	$id_ceco = $_GET["id_ceco"];
	if($id_ceco=='null'){
		$id_ceco=0;
	}
	$id_version = $_GET["id_version"];
	if($id_version=='null'){
		$id_version=0;
	}
	$id_categoria = $_GET["id_categoria"];
	if($id_categoria=='null'){
		$id_categoria=0;
	}
	$filtros="";
	if($id_ceco==0){
		$filtros=$filtros." and p.id_ceco = '".$id_ceco."'";
	}else{
		if($id_ceco=='null'){

		}else{
			$filtros=$filtros." and p.id_ceco = '".$id_ceco."'";
		}
	}
	if($id_version==0){
		$filtros=$filtros." and p.id_version = '".$id_version."'";
	}else{
		if($id_version=='null'){

		}else{
			$filtros=$filtros." and p.id_version = '".$id_version."'";
		}
	}
	if($id_categoria==0){
		$filtros=$filtros." and p.id_descripcion = '".$id_categoria."'";
	}else{
		if($id_version=='null'){

		}else{
			$filtros=$filtros." and p.id_descripcion = '".$id_categoria."'";
		}
	}

}
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$presupuesto->eliminar($id);
	if($res==1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
};
if(isset($_GET['getGlosa'])){
	$id=$_GET['getGlosa'];
	$res=$presupuesto->buscarId($id);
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
	$res=$presupuesto->buscarId($id);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['getVersion'])){
	$ano=$_GET['getVersion'];
	$res=$version->getByAno($ano);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['getVersionDetalle'])){
	$id=$_GET['getVersionDetalle'];
	$res=$version->buscarId($id);
	$res[0]["fecha_termino"] = date("d-m-Y",strtotime($res[0]["fecha_termino"]));
	$res[0]["fecha_inicio"] = date("d-m-Y",strtotime($res[0]["fecha_inicio"]));
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['getCuentasContables'])){
	$id_categoria=$_GET['getCuentasContables'];
	$res=$cuenta_contable->getByCategoria($id_categoria);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['getCategorias']) and isset($_GET['tipo_categoria'])){
	$id_ceco=$_GET['getCategorias'];
	$tipo_categoria=$_GET['tipo_categoria'];
	$res=$ceco->getCategoriasByTipoAndUsuario($id_ceco,$tipo_categoria,$_SESSION["id_usuario"]);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['getCategoriasProyecto'])){
	$id_proyecto=$_GET['getCategoriasProyecto'];
	$proy = new proyecto();
	$res=$proy->getCantidadCategorias($id_proyecto);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['getCategoriasByTipo'])){
	$id_tipo_categoria=$_GET['getCategoriasByTipo'];
	$id_proyecto=$_GET['id_proyecto'];
	$cat = new descripcion();
	$res=$cat->getByTipo($id_tipo_categoria,$id_proyecto);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['getCecosProyecto'])){
	$id_proyecto=$_GET['getCecosProyecto'];
	$proy = new proyecto();
	$res=$proy->getCantidadCecos($id_proyecto);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['getCategorias'])){
	$id_ceco=$_GET['getCategorias'];
	$res=$ceco->getCategorias($id_ceco);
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
		if($enero==""){$enero=0;}
		if($febrero==""){$febrero=0;}
		if($marzo==""){$marzo=0;}
		if($abril==""){$abril=0;}
		if($mayo==""){$mayo=0;}
		if($junio==""){$junio=0;}
		if($julio==""){$julio=0;}
		if($agosto==""){$agosto=0;}
		if($septiembre==""){$septiembre=0;}
		if($octubre==""){$octubre=0;}
		if($noviembre==""){$noviembre=0;}
		if($diciembre==""){$diciembre=0;}
		$presupuesto->setTipo($tipo);
		$presupuesto->setCategoria($categoria);
		$presupuesto->setId_ceco($id_ceco);
		$presupuesto->setId_cuenta($id_cuenta);
		$presupuesto->setId_descripcion($id_descripcion);
		$presupuesto->setId_proyecto($id_proyecto);
		$presupuesto->setId_version($id_version);
		$presupuesto->setAno($ano);		
		$presupuesto->setEnero(str_replace(",","",$enero));
		$presupuesto->setFebrero(str_replace(",","",$febrero));
		$presupuesto->setMarzo(str_replace(",","",$marzo));
		$presupuesto->setAbril(str_replace(",","",$abril));
		$presupuesto->setMayo(str_replace(",","",$mayo));
		$presupuesto->setJunio(str_replace(",","",$junio));
		$presupuesto->setJulio(str_replace(",","",$julio));
		$presupuesto->setAgosto(str_replace(",","",$agosto));
		$presupuesto->setSeptiembre(str_replace(",","",$septiembre));
		$presupuesto->setOctubre(str_replace(",","",$octubre));
		$presupuesto->setNoviembre(str_replace(",","",$noviembre));
		$presupuesto->setDiciembre(str_replace(",","",$diciembre));
		$total = str_replace(",","",$enero) + str_replace(",","",$febrero) + str_replace(",","",$marzo) + str_replace(",","",$abril) + str_replace(",","",$mayo) + str_replace(",","",$junio) + str_replace(",","",$julio) + str_replace(",","",$agosto) + str_replace(",","",$septiembre) + str_replace(",","",$octubre) + str_replace(",","",$noviembre) + str_replace(",","",$diciembre);
		$presupuesto->setTotal($total);
		$presupuesto->setId_usuario($id_usuario);
		$presupuesto->setFecha_actualizacion(date("Y-m-d H:i:s"));
		$presupuesto->setGlosa(str_replace("'","",$glosa));

		$res=$presupuesto->nuevo($presupuesto);
		$id_presupuesto=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		if($enero==""){$enero=0;}
		if($febrero==""){$febrero=0;}
		if($marzo==""){$marzo=0;}
		if($abril==""){$abril=0;}
		if($mayo==""){$mayo=0;}
		if($junio==""){$junio=0;}
		if($julio==""){$julio=0;}
		if($agosto==""){$agosto=0;}
		if($septiembre==""){$septiembre=0;}
		if($octubre==""){$octubre=0;}
		if($noviembre==""){$noviembre=0;}
		if($diciembre==""){$diciembre=0;}
		$presupuesto->setId_presupuesto($id);
		
		$presupuesto->setTipo($tipo);
		$presupuesto->setCategoria($categoria);
		$presupuesto->setId_ceco($id_ceco);
		$presupuesto->setId_cuenta($id_cuenta);
		$presupuesto->setId_descripcion($id_descripcion);
		$presupuesto->setId_proyecto($id_proyecto);
		$presupuesto->setId_version($id_version);
		$presupuesto->setAno($ano);
		//$total = $enero + $febrero + $marzo + $abril + $mayo + $junio + $julio + $agosto + $septiembre + $octubre + $noviembre + $diciembre;
		$total = str_replace(",","",$enero) + str_replace(",","",$febrero) + str_replace(",","",$marzo) + str_replace(",","",$abril) + str_replace(",","",$mayo) + str_replace(",","",$junio) + str_replace(",","",$julio) + str_replace(",","",$agosto) + str_replace(",","",$septiembre) + str_replace(",","",$octubre) + str_replace(",","",$noviembre) + str_replace(",","",$diciembre);
		$presupuesto->setTotal($total);
		$presupuesto->setEnero(str_replace(",","",$enero));
		$presupuesto->setFebrero(str_replace(",","",$febrero));
		$presupuesto->setMarzo(str_replace(",","",$marzo));
		$presupuesto->setAbril(str_replace(",","",$abril));
		$presupuesto->setMayo(str_replace(",","",$mayo));
		$presupuesto->setJunio(str_replace(",","",$junio));
		$presupuesto->setJulio(str_replace(",","",$julio));
		$presupuesto->setAgosto(str_replace(",","",$agosto));
		$presupuesto->setSeptiembre(str_replace(",","",$septiembre));
		$presupuesto->setOctubre(str_replace(",","",$octubre));
		$presupuesto->setNoviembre(str_replace(",","",$noviembre));
		$presupuesto->setDiciembre(str_replace(",","",$diciembre));
		$presupuesto->setId_usuario($id_usuario);
		$presupuesto->setFecha_actualizacion(date("Y-m-d H:i:s"));
		$presupuesto->setGlosa(str_replace("'","",$glosa));
		$res=$presupuesto->modificar($presupuesto);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'ppto_presupuesto';
$primaryKey = 'id_presupuesto';
$columns = array(
	array( 'db' => 'nombre_cuenta_contable',  'dt' => 0,
		'formatter' => function( $d, $row ) {
			return '<a href="#" data-toggle="tooltip" data-placement="top" title="Editar" onClick="javascript:modificar(\''.$row["id_presupuesto"].'\');">'.$row["codigo_cuenta_contable"]."-".$d."</a>";//print_r($row,true);
		}, 'field' => 'nombre_cuenta_contable' ),
	array( 'db' => 'enero',  'dt' => 1,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'enero' ),
	array( 'db' => 'febrero',  'dt' => 2,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'febrero' ),
	array( 'db' => 'marzo',  'dt' => 3,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'marzo' ),
	array( 'db' => 'abril',  'dt' => 4,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'abril' ),
	array( 'db' => 'mayo',  'dt' => 5,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'mayo' ),
	array( 'db' => 'junio',  'dt' => 6,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'junio' ),
	array( 'db' => 'julio',  'dt' => 7,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'julio' ),
	array( 'db' => 'agosto',  'dt' => 8,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'agosto' ),
	array( 'db' => 'septiembre',  'dt' => 9,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'septiembre' ),
	array( 'db' => 'octubre',  'dt' => 10,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'octubre' ),
	array( 'db' => 'noviembre',  'dt' => 11,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'noviembre' ),
	array( 'db' => 'diciembre',  'dt' => 12,
		'formatter' => function( $d, $row ) {
			return "".number_format($d,0,",",".");
		}, 'field' => 'diciembre' ),
	array( 'db' => 'total','dt' => 13, 'field' => 'total'),

	array( 'db' => 'id_presupuesto','dt' => 14,
		'formatter' => function( $d, $row ) {
			//$editar="<button style='displai:inline;' onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button data-toggle='tooltip' data-placement='top' title='Eliminar registro'  onClick='javascript:eliminar(\"".$d."\");'><img  src='images/del.png'/></button>";
			$detalle="<button data-toggle='tooltip' data-placement='top' title='Ver Glosa'  onClick='javascript:ver_glosa(\"".$d."\");'><img src='images/sel.png'/></button>";
			$d='<div class="d-inline" style="width:100%"><center>'.$editar.' '.$eliminar.' '.$detalle.'</center></div>';
			return $d;
		}, 'field' => 'id_presupuesto' ),
	array( 'db' => 'codigo_cuenta_contable',  'dt' => 15, 'field' => 'codigo_cuenta_contable' )
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
$joinQuery = " FROM {$table} as P inner join ppto_cuenta_contable as C on p.id_cuenta = c.id_cuenta_contable";
$extraWhere = ' 1=1 and id_ceco in ('. $lst_id_cecos.') and id_proyecto=0 '.$filtros;

//echo $joinQuery.$extraWhere;exit;

require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
