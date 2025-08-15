<?php
include_once('../DAL/presupuesto.php');
include_once('../DAL/version.php');
include_once('../DAL/cuenta_contable.php');
include_once('../DAL/descripcion.php');
$presupuesto = new presupuesto();
$version = new version();
$cuenta_contable = new cuenta_contable();
$descripcion= new descripcion();
$id_usuario = $_SESSION["id_usuario"];
/*
$id_proyecto=0;
$tipo_presupuesto = "";
$id_version = 0;
$id_categoria = 0;
$id_ceco = 0;
if(isset($_GET['tipo']) and isset($_GET['id_proyecto'] and isset($_GET['id_ceco'] and isset($_GET['id_version'] and isset($_GET['id_categoria'])){
	$tipo_presupuesto = $_GET['tipo'];
	$id_proyecto = $_GET['id_proyecto'];
	$id_ceco = $_GET["id_ceco"];
	$id_version = $_GET["id_version"];
	$id_categoria = $_GET["id_categoria"];
}*/
$filtros="";
$id_ceco = "";
$id_version = "";
$id_categoria = "";
$id_proyecto = "";
$tipo_presupuesto = "";
$anio = "";
if(isset($_GET["id_ceco"]) || isset($_GET["id_version"]) || isset($_GET["id_categoria"]) || isset($_GET["id_proyecto"]) || isset($_GET["tipo"])) {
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
	$id_proyecto = $_GET["id_proyecto"];
	if($id_proyecto=='null'){
		$id_proyecto=0;
	}
	$tipo_presupuesto = $_GET["tipo"];
	$filtros="";
	if($id_ceco==0){
		$filtros=$filtros." and id_ceco = '".$id_ceco."'";
	}else{
		if($id_ceco=='null'){

		}else{
			$filtros=$filtros." and id_ceco = '".$id_ceco."'";
		}
	}
	if($id_version==0){
		$filtros=$filtros." and id_version = '".$id_version."'";
	}else{
		$filtros=$filtros." and id_version = '".$id_version."'";
	}
	if($id_categoria==0){
		$filtros=$filtros." and id_descripcion = '".$id_categoria."'";
	}else{
		if($id_categoria=='null'){

		}else{
			$filtros=$filtros." and id_descripcion = '".$id_categoria."'";
		}
	}
	if($tipo_presupuesto==''){
		if($tipo_presupuesto=='null'){

		}else{
			$filtros=$filtros." and tipo = '".$tipo_presupuesto."'";
		}
	}else{
		$filtros=$filtros." and tipo = '".$tipo_presupuesto."'";
	}
	if($id_proyecto==0){
		$filtros=$filtros." and id_proyecto = '".$id_proyecto."'";
	}else{
		if($id_proyecto=='null'){

		}else{
			$filtros=$filtros." and id_proyecto = '".$id_proyecto."'";
		}
	}

}
//echo $filtros;exit;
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
if(isset($_GET['getCuentasContables'])){
	$id_categoria=$_GET['getCuentasContables'];
	$res_categoria = $descripcion->buscarIdWithTipo($id_categoria);
	//print_r($res_categoria);exit;
	$res=$cuenta_contable->getByCategoria($id_categoria);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res,'tipo'=>$res_categoria[0]["nombre_tipo_categoria"]);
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
	/*array( 'db' => 'nombre_cuenta_contable',  'dt' => 0,
		'formatter' => function( $d, $row ) {

			return $row["codigo_cuenta_contable"]."-".$d;//print_r($row,true);
		}, 'field' => 'nombre_cuenta_contable' ),*/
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
	array( 'db' => 'enero + febrero + marzo + abril + mayo + junio + julio + agosto + septiembre + octubre + noviembre + diciembre',   'dt' => 13,
		'formatter' => function( $d, $row ) {
			return "$".number_format($d,0,",",".");
		}),
	array( 'db' => 'id_presupuesto','dt' => 14 ),array(
		'db'        => 'id_presupuesto',
		'dt'        => 14,
		'formatter' => function( $d, $row ) {
			//$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button  data-toggle='tooltip' data-placement='top' title='Eliminar registro' onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$detalle="<button data-toggle='tooltip' data-placement='top' title='Ver Glosa' onClick='javascript:ver_glosa(\"".$d."\");'><img src='images/sel.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.' '.$detalle.'</center>';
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
//$extraWhere = " 1=1 and id_usuario='".$_SESSION["id_usuario"]."' ".$filtros;
$extraWhere = " 1=1 ".$filtros;
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
