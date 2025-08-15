<?php

include_once('../DAL/pp_nomina.php');
include_once('../DAL/pp_profesor.php');
include_once('../DAL/pp_nomina_detalle.php');

$pp_nomina = new pp_nomina();
$pp_nomina_detalle = new pp_nomina_detalle();
$pp_profesor= new pp_profesor();
extract($_POST);
/*
$archivo = $_FILES["archivo"]["tmp_name"];
$file = fopen($archivo, 'r');
while(!feof($file)) {
	$csv = explode(";",fgets($file));
	$regs++;
}
fclose($file);
echo $regs;exit;
*/

$pp_nomina->setNumero_nomina($numero_nomina);
$pp_nomina->setDescripcion($descripcion);
$pp_nomina->setFecha_carga(date("d-m-Y H:i:s",strtotime($fecha_carga)));
//$pp_nomina->setFecha_carga(date("Y-m-d H:i:s",strtotime($fecha_carga)));
$pp_nomina->setTipo_nomina($tipo_nomina);
$pp_nomina->setMes_pago('01-'.$mes_p.'-'.$ano_p);
$pp_nomina->setCant_registros(0);
$pp_nomina->setTotal(0);
$pp_nomina->setEstado_nomina('Cargada');
$pp_nomina->setUsuario(1);
//$pp_nomina->setFecha_actualizacion(date("Y-m-d H:i:s"));
$pp_nomina->setFecha_actualizacion(date("d-m-Y H:i:s"));
//$pp_nomina->setFecha_actualizacion(NULL);
$id_nomina=$pp_nomina->nuevo($pp_nomina);

if($id_nomina>0){

}else{
	
	echo "Error:".$id_nomina;exit;
}

$archivo = $_FILES["archivo"]["tmp_name"];

$file = fopen($archivo, 'r');
$x=0;
$cargados=0;
$errores = 0;
$total=0;
while(!feof($file)) {
	$csv = explode(";",fgets($file));
	if($x>0){
		if($csv[0]!=''){

			$pp_nomina_detalle->setId_nomina($id_nomina);
			//$pp_nomina_detalle->setN_contrato($csv[0]);
			$pp_nomina_detalle->setN_contrato(NULL);
			/*
			$pp_nomina_detalle->setTipo_programa($csv[1]);
			$pp_nomina_detalle->setModalidad($csv[2]);
			$pp_nomina_detalle->setJornada($csv[3]);
			$pp_nomina_detalle->setFacultad(utf8_encode($csv[4]));
			$pp_nomina_detalle->setEscuela(utf8_encode($csv[5]));
			*/
			//$pp_nomina_detalle->setCarrera(utf8_encode($csv[6]));
			$pp_nomina_detalle->setCarrera(utf8_encode($csv[0]));
			//$pp_nomina_detalle->setIdcartola($csv[7]);

			$pp_nomina_detalle->setIdcartola($csv[1]);
			//$pp_nomina_detalle->setRut($csv[8]);
			$pp_nomina_detalle->setRut($csv[2]);
			//buscar docente por rut en tabla pp_profesor
			$res_profesor = $pp_profesor->buscarRut($csv[2]);
			if(sizeof($res_profesor)>0){
				$nombre = $res_profesor[0]["nombre"];
				$paterno = $res_profesor[0]["paterno"];
				$materno = $res_profesor[0]["materno"];
			}else{
				$nombre = "NN";
				$paterno = "NN";
				$materno = "NN";
			}
			//$pp_nomina_detalle->setNombres(utf8_encode($csv[9]));
			$pp_nomina_detalle->setNombres(utf8_encode($nombre));
			//$pp_nomina_detalle->setAp_paterno(utf8_encode($csv[10]));
			$pp_nomina_detalle->setAp_paterno(utf8_encode($paterno));
			//$pp_nomina_detalle->setAp_materno(utf8_encode($csv[11]));
			$pp_nomina_detalle->setAp_materno(utf8_encode($materno));
			//$pp_nomina_detalle->setAsignaturas(utf8_encode($csv[12]));
			$pp_nomina_detalle->setAsignaturas(utf8_encode($csv[6]));
			//$pp_nomina_detalle->setCod_asig($csv[13]);
			$pp_nomina_detalle->setCod_asig(utf8_encode($csv[7]));
			//$pp_nomina_detalle->setSeccion($csv[14]);
			$pp_nomina_detalle->setSeccion(utf8_encode($csv[8]));
			/*
			$pp_nomina_detalle->setAlumnos($csv[15]);
			$pp_nomina_detalle->setCategoria(utf8_encode($csv[16]));
			$pp_nomina_detalle->setFecha_inicio($csv[17]);
			$pp_nomina_detalle->setFecha_termino($csv[18]);
			$pp_nomina_detalle->setCosto_total($csv[19]);
			$pp_nomina_detalle->setClases_dictadas($csv[20]);
			*/
			//$pp_nomina_detalle->setMonto_cuota($csv[21]);
			$monto =str_replace("\/n","",$csv[9]);
			$monto =str_replace("\/r","",$monto);
			$monto =str_replace("/r","",$monto);
			$monto =str_replace("/n","",$monto);
			$monto =trim(str_replace(" ","",$monto));
			$pp_nomina_detalle->setMonto_cuota($monto);
			
			/*
			$pp_nomina_detalle->setObservacion_escuela(utf8_encode($csv[22]));
			$pp_nomina_detalle->setObservacion_docencia(utf8_encode($csv[23]));
			*/
			//$pp_nomina_detalle->setObservacion_rrhh(utf8_encode($csv[24]));
			if(isset($csv[10])){
				$pp_nomina_detalle->setObservacion_rrhh(utf8_encode($csv[10]));	
			}else{
				$pp_nomina_detalle->setObservacion_rrhh(NULL);	
			}
			
			$pp_nomina_detalle->setId_boleta(0);
			$pp_nomina_detalle->setMonto_pago(0);
			$pp_nomina_detalle->setFecha_actualizacion(NULL);
			$res=$pp_nomina_detalle->nuevo($pp_nomina_detalle);
			
			if($res==1){
				$cargados++;
				$total = $total + $monto;
			}else{
				$errores++;
				echo $errores;
				print_r($pp_nomina_detalle);
				print_r($res);exit;	
			}
		}
		
	}
	$x++;
	
}
fclose($file);
$pp_nomina->updateRegistros($id_nomina,$cargados);
$pp_nomina->updateTotal($id_nomina,$total);
echo "<script>alert('Proceso completado con : ".$cargados." cargados y ".$errores. " errores.');</script>";
echo "<script>location.href='../carga_pago_docente.php';</script>";
?>
