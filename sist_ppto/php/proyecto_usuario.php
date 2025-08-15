<?php
include_once('../DAL/proyecto.php');
include_once('../DAL/usuario.php');
$proyecto = new proyecto();
$usuario = new usuario();
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$proyecto->eliminar($id);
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
	$res=$proyecto->buscarId($id);
	$res_usuario = $usuario->buscarId($res[0]["id_usuario"]);
	$res[0]["fecha_inicio"]=date("d-m-Y",strtotime($res[0]["fecha_inicio"]));
	$res[0]["fecha_termino"]=date("d-m-Y",strtotime($res[0]["fecha_termino"]));
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res,'nombre_usuario'=>$res_usuario[0]["nombre_usuario"]);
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
		if(!isset($estado_proyecto)){
			$estado_proyecto=1;
		}
		$proyecto->setNombre(str_replace("'","",$nombre));
		$proyecto->setDescripcion(str_replace("'","",$descripcion));
		$proyecto->setAno($ano);
		$proyecto->setFecha_inicio(date("Y-m-d",strtotime($fecha_inicio)));
		$proyecto->setFecha_termino(date("Y-m-d",strtotime($fecha_termino)));
		$proyecto->setEstado_proyecto(2);
		$proyecto->setTipo_proyecto($tipo_proyecto);
		//$proyecto->setId_usuario($_SESSION["id_usuario"]);
		$proyecto->setId_usuario($id_usuario_asigna);
		$res=$proyecto->nuevo($proyecto);
		$id_proyecto=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		if(!isset($estado_proyecto)){
			$estado_proyecto=1;
		}
		$proyecto->setId_proyecto($id);
		$proyecto->setNombre(str_replace("'","",$nombre));
		$proyecto->setDescripcion(str_replace("'","",$descripcion));
		$proyecto->setAno($ano);
		$proyecto->setFecha_inicio($fecha_inicio);
		$proyecto->setFecha_termino($fecha_termino);
		$proyecto->setEstado_proyecto(2);
		$proyecto->setTipo_proyecto($tipo_proyecto);
		$proyecto->setId_usuario($id_usuario_asigna);
		$res=$proyecto->modificar($proyecto);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'ppto_proyecto';
$primaryKey = 'id_proyecto';
if($_SESSION["perfil"]=='admin'){
	$columns = array(
		array( 'db' => 'nombre',  'dt' => 0, 'field' => 'nombre' ),
		array( 'db' => 'descripcion',  'dt' => 1, 'field' => 'descripcion' ),
		array( 'db' => 'ano',  'dt' => 2, 'field' => 'ano' ),
		array( 'db' => 'fecha_inicio',  'dt' => 3,
		'formatter' => function( $d, $row ) {
				return date("d-m-Y",strtotime($d));
			}, 'field' => 'fecha_inicio' ),
		array( 'db' => 'fecha_termino',  'dt' => 4,
		'formatter' => function( $d, $row ) {
				return date("d-m-Y",strtotime($d));
			}, 'field' => 'fecha_termino' ),
		array( 'db' => 'nombre_estado_proyecto',  'dt' => 5,
		'formatter' => function( $d, $row ) {
				return $d;
			}, 'field' => 'nombre_estado_proyecto' ),
		array( 'db' => 'nombre_tipo_proyecto',  'dt' => 6,
		'formatter' => function( $d, $row ) {
				return $d;
			}, 'field' => 'nombre_tipo_proyecto' ),
		array( 'db' => '1','dt' => 7,
			'formatter' => function( $d, $row ) {
				$p = new proyecto();
				$res_total = $p->getCantidadCecos($row["id_proyecto"]);
				$editar='<a href="#" onclick="p_ceco('.$row["id_proyecto"].',\''.$row["nombre"].'\');return false;">('.sizeof($res_total).') Agregar</a>';
				$d=$editar;
				return $d;
			}, 'field' => '1' ),
		array( 'db' => '2','dt' => 8,
			'formatter' => function( $d, $row ) {
				$p = new proyecto();
				$res_total = $p->getCantidadCategorias($row["id_proyecto"]);
				$editar='<a href="#" onclick="p_categoria('.$row["id_proyecto"].',\''.$row["nombre"].'\');return false;">('.sizeof($res_total).') Agregar</a>';
				$d=$editar;
				return $d;
			}, 'field' => '2' ),
		array( 'db' => 'id_proyecto','dt' => 9,
			'formatter' => function( $d, $row ) {
				$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
				$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
				$d='<center>'.$editar.' '.$eliminar.'</center>';
				return $d;
			}, 'field' => 'id_proyecto' )
	);
}else{
	$columns = array(
		array( 'db' => 'nombre',  'dt' => 0, 'field' => 'nombre' ),
		array( 'db' => 'descripcion',  'dt' => 1, 'field' => 'descripcion' ),
		array( 'db' => 'ano',  'dt' => 2, 'field' => 'ano' ),
		array( 'db' => 'fecha_inicio',  'dt' => 3,
		'formatter' => function( $d, $row ) {
				return date("d-m-Y",strtotime($d));
			}, 'field' => 'fecha_inicio' ),
		array( 'db' => 'fecha_termino',  'dt' => 4,
		'formatter' => function( $d, $row ) {
				return date("d-m-Y",strtotime($d));
			}, 'field' => 'fecha_termino' ),
		array( 'db' => 'nombre_estado_proyecto',  'dt' => 5,
		'formatter' => function( $d, $row ) {
				return $d;
			}, 'field' => 'nombre_estado_proyecto' ),
		array( 'db' => 'nombre_tipo_proyecto',  'dt' => 6,
		'formatter' => function( $d, $row ) {
				return $d;
			}, 'field' => 'nombre_tipo_proyecto' ),
		array( 'db' => '1','dt' => 7,
			'formatter' => function( $d, $row ) {
				$p = new proyecto();
				$res_total = $p->getCantidadCecos($row["id_proyecto"]);
				$editar='<a href="#" onclick="p_ceco('.$row["id_proyecto"].',\''.$row["nombre"].'\');return false;">('.sizeof($res_total).') Agregar</a>';
				$d=$editar;
				return $d;
			}, 'field' => '1' ),
		array( 'db' => 'id_proyecto','dt' => 8,
			'formatter' => function( $d, $row ) {
				$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
				$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
				$d='<center>'.$editar.' '.$eliminar.'</center>';
				return $d;
			}, 'field' => 'id_proyecto' )
	);
}
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
$joinQuery = " FROM {$table} as p left join ppto_estado_proyecto as ep on p.estado_proyecto = ep.id_estado_proyecto left join ppto_tipo_proyecto as tp on tp.id_tipo_proyecto = p.tipo_proyecto ";
$extraWhere = ' 1=1 ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
