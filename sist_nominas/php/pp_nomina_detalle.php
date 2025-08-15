<?php
include_once('../DAL/pp_nomina_detalle.php');
$pp_nomina_detalle = new pp_nomina_detalle();
$filtro='';
if(isset($_GET['id_nomina'])){
	$filtro=$filtro." and id_nomina = '".$_GET['id_nomina']."'";
}
if(isset($_GET['eliminar'])){
	$id=$_GET['eliminar'];
	$res=$pp_nomina_detalle->eliminar($id);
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
	$res=$pp_nomina_detalle->buscarId($id);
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

		if(isset($costo_total)){
			if($costo_total!=''){
				
			}else{
				$costo_total=0;
			}
		}else{
			$costo_total=0;
		}
		if(isset($alumnos)){
			if($alumnos!=''){
				
			}else{
				$alumnos=0;
			}
		}else{
			$alumnos=0;
		}
		if(isset($clases_dictadas)){
			if($clases_dictadas!=''){
				
			}else{
				$clases_dictadas=0;
			}
		}else{
			$clases_dictadas=0;
		}

		$pp_nomina_detalle->setId_nomina($id_nomina);
		
		if(isset($n_contrato)){
			if($n_contrato!=''){
				$pp_nomina_detalle->setN_contrato($n_contrato);
			}else{
				$pp_nomina_detalle->setN_contrato(0);
			}
		}else{
			$pp_nomina_detalle->setN_contrato(0);
		}
		$pp_nomina_detalle->setTipo_programa($tipo_programa);
		$pp_nomina_detalle->setModalidad($modalidad);
		$pp_nomina_detalle->setJornada($jornada);
		$pp_nomina_detalle->setFacultad($facultad);
		$pp_nomina_detalle->setEscuela($escuela);
		$pp_nomina_detalle->setCarrera($carrera);
		$pp_nomina_detalle->setIdcartola($idcartola);
		$pp_nomina_detalle->setRut($rut);
		$pp_nomina_detalle->setNombres($nombres);
		$pp_nomina_detalle->setAp_paterno($ap_paterno);
		$pp_nomina_detalle->setAp_materno($ap_materno);
		$pp_nomina_detalle->setAsignaturas($asignaturas);
		$pp_nomina_detalle->setCod_asig($cod_asig);
		$pp_nomina_detalle->setSeccion($seccion);
		$pp_nomina_detalle->setAlumnos($alumnos);
		$pp_nomina_detalle->setCategoria($categoria);
		$pp_nomina_detalle->setFecha_inicio(date("d-m-Y",strtotime($fecha_inicio)));
		$pp_nomina_detalle->setFecha_termino(date("d-m-Y",strtotime($fecha_termino)));
		//$pp_nomina_detalle->setFecha_inicio(date("Y-m-d",strtotime($fecha_inicio)));
		//$pp_nomina_detalle->setFecha_termino(date("Y-m-d",strtotime($fecha_termino)));
		$pp_nomina_detalle->setCosto_total($costo_total);
		$pp_nomina_detalle->setClases_dictadas($clases_dictadas);
		$pp_nomina_detalle->setMonto_cuota($monto_cuota);
		$pp_nomina_detalle->setObservacion_escuela($observacion_escuela);
		$pp_nomina_detalle->setObservacion_docencia($observacion_docencia);
		$pp_nomina_detalle->setObservacion_rrhh($observacion_rrhh);
		if(isset($id_boleta)){
			if($id_boleta!=''){
				$pp_nomina_detalle->setId_boleta($id_boleta);	
			}else{
				$pp_nomina_detalle->setId_boleta(0);
			}
		}else{
			$pp_nomina_detalle->setId_boleta(0);
		}
		if(isset($monto_pago)){
			if($monto_pago!=''){
				$pp_nomina_detalle->setMonto_pago($monto_pago);	
			}else{
				$pp_nomina_detalle->setMonto_pago(0);	
			}
		}else{
			$pp_nomina_detalle->setMonto_pago(0);
		}
		
		$pp_nomina_detalle->setFecha_actualizacion(date("d-m-Y H:i:s"));
		//$pp_nomina_detalle->setFecha_actualizacion(date("Y-m-d H:i:s"));
		$res=$pp_nomina_detalle->nuevo($pp_nomina_detalle);
		$id_pp_nomina_detalle=$res;
		$data=array('success'=>true,'res'=>$res);
	}else{
		if(isset($costo_total)){
			if($costo_total!=''){
				
			}else{
				$costo_total=0;
			}
		}else{
			$costo_total=0;
		}
		if(isset($alumnos)){
			if($alumnos!=''){
				
			}else{
				$alumnos=0;
			}
		}else{
			$alumnos=0;
		}
		if(isset($clases_dictadas)){
			if($clases_dictadas!=''){
				
			}else{
				$clases_dictadas=0;
			}
		}else{
			$clases_dictadas=0;
		}

		$pp_nomina_detalle->setId_nomina_detalle($id);
		$pp_nomina_detalle->setId_nomina($id_nomina);
		if(isset($n_contrato)){
			if($n_contrato!=''){
				$pp_nomina_detalle->setN_contrato($n_contrato);
			}else{
				$pp_nomina_detalle->setN_contrato(0);
			}
		}else{
			$pp_nomina_detalle->setN_contrato(0);
		}
		
		$pp_nomina_detalle->setTipo_programa($tipo_programa);
		$pp_nomina_detalle->setModalidad($modalidad);
		$pp_nomina_detalle->setJornada($jornada);
		$pp_nomina_detalle->setFacultad($facultad);
		$pp_nomina_detalle->setEscuela($escuela);
		$pp_nomina_detalle->setCarrera($carrera);
		$pp_nomina_detalle->setIdcartola($idcartola);
		$pp_nomina_detalle->setRut($rut);
		$pp_nomina_detalle->setNombres($nombres);
		$pp_nomina_detalle->setAp_paterno($ap_paterno);
		$pp_nomina_detalle->setAp_materno($ap_materno);
		$pp_nomina_detalle->setAsignaturas($asignaturas);
		$pp_nomina_detalle->setCod_asig($cod_asig);
		$pp_nomina_detalle->setSeccion($seccion);
		$pp_nomina_detalle->setAlumnos($alumnos);
		$pp_nomina_detalle->setCategoria($categoria);
		$pp_nomina_detalle->setFecha_inicio($fecha_inicio);
		$pp_nomina_detalle->setFecha_termino($fecha_termino);
		$pp_nomina_detalle->setCosto_total($costo_total);
		$pp_nomina_detalle->setClases_dictadas($clases_dictadas);
		$pp_nomina_detalle->setMonto_cuota($monto_cuota);
		$pp_nomina_detalle->setObservacion_escuela($observacion_escuela);
		$pp_nomina_detalle->setObservacion_docencia($observacion_docencia);
		$pp_nomina_detalle->setObservacion_rrhh($observacion_rrhh);
		if(isset($id_boleta)){
			if($id_boleta!=''){
				$pp_nomina_detalle->setId_boleta($id_boleta);	
			}else{
				$pp_nomina_detalle->setId_boleta(0);
			}
		}else{
			$pp_nomina_detalle->setId_boleta(0);
		}
		if(isset($monto_pago)){
			if($monto_pago!=''){
				$pp_nomina_detalle->setMonto_pago($monto_pago);	
			}else{
				$pp_nomina_detalle->setMonto_pago(0);	
			}
		}else{
			$pp_nomina_detalle->setMonto_pago(0);
		}
		$pp_nomina_detalle->setMonto_pago($monto_pago);
		$pp_nomina_detalle->setFecha_actualizacion(date("d-m-Y H:i:s"));
		$res=$pp_nomina_detalle->modificar($pp_nomina_detalle);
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
$table = 'pp_nomina_detalle';
$primaryKey = 'id_nomina_detalle';
$columns = array(
	array( 'db' => 'id_nomina_detalle','dt' => $i++ ,
		'formatter' => function( $d, $row ) {
			$editar="<button onClick='javascript:modificar(\"".$d."\");'><img src='images/edit.png'/></button>";
			$eliminar="<button onClick='javascript:eliminar(\"".$d."\");'><img src='images/del.png'/></button>";
			$subir_boleta="<button title='Subir boleta' onClick='javascript:subir_boleta(\"".$row['id_nomina']."\",\"".$row['rut']."\",0);'><img alt='Subir boleta' src='images/sel.png'/></button>";
			$d='<center>'.$editar.' '.$eliminar.' '.$subir_boleta.'</center>';
			return $d;
		}, 'field' => 'id_nomina_detalle' ),
	//array( 'db' => 'id_nomina',  'dt' => $i++, 'field' => 'id_nomina' ),
	//array( 'db' => 'n_contrato',  'dt' => $i++, 'field' => 'n_contrato' ),
	//array( 'db' => 'tipo_programa',  'dt' => $i++, 'field' => 'tipo_programa' ),
	//array( 'db' => 'modalidad',  'dt' => $i++, 'field' => 'modalidad' ),
	//array( 'db' => 'jornada',  'dt' => $i++, 'field' => 'jornada' ),
	//array( 'db' => 'facultad',  'dt' => $i++, 'field' => 'facultad' ),
	//array( 'db' => 'escuela',  'dt' => $i++, 'field' => 'escuela' ),
	//array( 'db' => 'carrera',  'dt' => $i++, 'field' => 'carrera' ),
	array( 'db' => 'idcartola',  'dt' => $i++, 'field' => 'idcartola' ),
	array( 'db' => 'rut',  'dt' => $i++, 'field' => 'rut' ),
	array( 'db' => 'nombres',  'dt' => $i++, 'field' => 'nombres' ),
	array( 'db' => 'ap_paterno',  'dt' => $i++, 'field' => 'ap_paterno' ),
	array( 'db' => 'ap_materno',  'dt' => $i++, 'field' => 'ap_materno' ),
	array( 'db' => 'asignaturas',  'dt' => $i++, 'field' => 'asignaturas' ),
	//array( 'db' => 'cod_asig',  'dt' => $i++, 'field' => 'cod_asig' ),
	array( 'db' => 'seccion',  'dt' => $i++, 'field' => 'seccion' ),
	//array( 'db' => 'alumnos',  'dt' => $i++, 'field' => 'alumnos' ),
	//array( 'db' => 'categoria',  'dt' => $i++, 'field' => 'categoria' ),
	//array( 'db' => 'fecha_inicio',  'dt' => $i++, 'field' => 'fecha_inicio' ),
	//array( 'db' => 'fecha_termino',  'dt' => $i++, 'field' => 'fecha_termino' ),
	//array( 'db' => 'costo_total',  'dt' => $i++, 'field' => 'costo_total' ),
	array( 'db' => 'clases_dictadas',  'dt' => $i++, 'field' => 'clases_dictadas' ),
	array( 'db' => 'monto_cuota',  'dt' => $i++, 'field' => 'monto_cuota' ),
	//array( 'db' => 'observacion_escuela',  'dt' => $i++, 'field' => 'observacion_escuela' ),
	//array( 'db' => 'observacion_docencia',  'dt' => $i++, 'field' => 'observacion_docencia' ),
	//array( 'db' => 'observacion_rrhh',  'dt' => $i++, 'field' => 'observacion_rrhh' ),
	array( 'db' => 'id_boleta',  'dt' => $i++, 'field' => 'id_boleta' ),
	array( 'db' => 'monto_pago',  'dt' => $i++, 'field' => 'monto_pago' ),
	array( 'db' => 'id_nomina',  'dt' => $i++, 'field' => 'id_nomina' )
	//array( 'db' => 'fecha_actualizacion',  'dt' => $i++, 'field' => 'fecha_actualizacion' ),
	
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
