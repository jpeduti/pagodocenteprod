 <?php
include_once('../DAL/usuario.php');
$usuario = new usuario();
if(isset($_GET['id_ceco']) and isset($_GET['id_usuario']) ){
	$id_ceco=$_GET['id_ceco'];
	$id_usuario=$_GET['id_usuario'];
	$res_buscar=$usuario->buscar_ceco($id_ceco,$id_usuario);
	if(sizeof($res_buscar)==0){
		$res=$usuario->agregar_ceco($id_ceco,$id_usuario);
	}else{
		$res=$usuario->quitar_ceco($id_ceco,$id_usuario);
	}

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
	$res=$usuario->eliminar($id);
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
	$res=$usuario->buscarId($id);
	if(sizeof($res)>=1){
		$data=array('success'=>true,'res'=>$res);
	}else{
		$data=array('success'=>false,'res'=>$res);
	}
	echo json_encode($data);
	exit;
}
if(isset($_GET['ceco'])){
	$id=$_GET['ceco'];
	$res=$usuario->buscarId($id);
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
		$usuario->setNombre_usuario($nombre_usuario);
		$res=$usuario->nuevo($usuario);
		$id_usuario=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		$usuario->setId_usuario($id);
		$usuario->setNombre_usuario($nombre_usuario);
		$res=$usuario->modificar($usuario);
		if($res==1){
			$data=array('success'=>true,'res'=>$res);
		}else{
			$data=array('success'=>false,'res'=>$res);
		}
	}
	echo json_encode($data);
	exit;
}
$table = 'usuario';
$primaryKey = 'id_usuario';
$i=0;
$columns = array(
	array( 'db' => 'nombre_usuario',  'dt' => $i++, 'field' => 'nombre_usuario' ),
	array( 'db' => 'id_usuario','dt' => $i++, 
		'formatter' => function( $d, $row ) {
			$sel="<button onClick='javascript:seleccionar_usuario(\"".$d."\",\"".$row["nombre_usuario"]."\");'><img src='images/sel.png'/></button>";
			
			$d='<center>'.$sel.'</center>';
			return $d;
		}, 'field' => 'id_usuario' )
);
$sql_details = array(
	'user' => username,
	'pass' => password,
	'db'   => dbname,
	'host' => servername
);
$joinQuery = " FROM {$table} ";
$extraWhere = ' 1=1 ';
require( '../lib/sspc_mssql.php' );
echo json_encode(
	SSP::simple( $_GET, $sql_details, $table, $primaryKey, $columns, $joinQuery, $extraWhere )
);
?>
