<?php
include_once('../../DAL/pp_nomina.php');
include_once('../../DAL/pp_boleta.php');
include_once('../../DAL/pp_nomina_detalle.php');

$pp_nomina = new pp_nomina();
$pp_nomina_detalle = new pp_nomina_detalle();
$pp_boleta = new pp_boleta();

$id_nomina = $_POST["nid"];
$res_nomina= $pp_nomina->buscarId($id_nomina);
$lst_detalle = $pp_nomina_detalle->buscarIdNominaRut($id_nomina,$_SESSION["rut"]);

$mes_pago_nomina = date("m",strtotime($res_nomina[0]['mes_pago']));
$ano_pago_nomina = date("Y",strtotime($res_nomina[0]['mes_pago']));
$total=0;
foreach ($lst_detalle as $i) {
	$total=$total+$i["monto_cuota"];
}



$lst_detalle = $pp_nomina_detalle->buscarIdNominaRut($id_nomina,$_SESSION["rut"]);
$dir='/usr/share/nginx/pagodocenteprod/boletas/'.$_SESSION["rut"];

$x = mkdir($dir,0755);
//$x=unlink('/usr/share/nginx/pagodocenteqa/sist_nominas/docentes/php/boletas/5297781-9/PagoPCI_imsSantiago.pdf');
//echo $x;exit;
$boleta=basename($_FILES["boleta"]["name"]);
$nombre_boleta=basename($_FILES["boleta"]["name"]);
$xml=basename($_FILES["xml"]["name"]);
$nombre_xml=basename($_FILES["xml"]["name"]);
$target_file_boleta = $dir .'/'. $boleta;
$target_file_xml = $dir .'/'. $xml;

$ext1 = strtolower(pathinfo($target_file_boleta,PATHINFO_EXTENSION));
$ext2 = strtolower(pathinfo($target_file_xml,PATHINFO_EXTENSION));
/*
if($ext1==$ext2){
	//err
	exit;
}
*/




if(move_uploaded_file($_FILES["boleta"]["tmp_name"], $target_file_boleta)){

}else{
	//err
	echo "<script>alert('Debe subir archivo de boleta.');location.href='../subir_boleta.php?nid=".$id_nomina."';</script>";
	exit;
}

if(move_uploaded_file($_FILES["xml"]["tmp_name"], $target_file_xml)){
	
	$xml=simplexml_load_file($target_file_xml) or die("Error: Cannot create object");
	//print_r($xml);exit;
	//echo $xml->totalHonorarios;exit;
	//VALIDAR RUT INSTITUCION
	if('71602500-4'!=$xml->rutReceptor.'-'.$xml->dvReceptor){
		echo "<script>alert('Rut no coincide con el rut de la institucion 71602500-4.');location.href='../subir_boleta.php?nid=".$id_nomina."';</script>";
		exit;
	}

	//VALIDAR RUT
	if($_SESSION["rut"]!=$xml->rutEmisor.'-'.$xml->dvEmisor){
		echo "<script>alert('Rut no coincide.');location.href='../subir_boleta.php?nid=".$id_nomina."';</script>";
		exit;
	}
	//VALIDAR MES Y AÑO BOLETA CON MES Y AÑO NOMINA
	//mes_pago_nomina ano_pago_nomina
	if($mes_pago_nomina!=date("m",strtotime($xml->fechaBoleta))){
		echo "<script>alert('Mes ".date("m",strtotime($xml->fechaBoleta))." de boleta no corresponde al mes ".$mes_pago_nomina." de pago de nomina.');location.href='../subir_boleta.php?nid=".$id_nomina."';</script>";
		exit;
	}
	if($ano_pago_nomina!=date("Y",strtotime($xml->fechaBoleta))){
		echo "<script>alert('Año ".date("Y",strtotime($xml->fechaBoleta))." de boleta no corresponde al año ".$ano_pago_nomina." de pago de nomina.');location.href='../subir_boleta.php?nid=".$id_nomina."';</script>";
		exit;
	}
	//VALIRDAR MONTO
	if($total==$xml->totalHonorarios){
		//update
		//echo 'ok';exit;

		$pp_boleta->setId_nomina($id_nomina);
		$pp_boleta->setFecha_boleta(date("d-m-Y",strtotime($xml->fechaBoleta)));
		// $pp_boleta->setFecha_boleta(date("Y-m-d",strtotime($xml->fechaBoleta)));
		$pp_boleta->setNumero_boleta($xml->numeroBoleta);
		$pp_boleta->setTotal($xml->totalHonorarios);
		$pp_boleta->setImpuesto($xml->impuestoHonorarios);
		$pp_boleta->setLiquido($xml->liquidoHonorarios);
		$pp_boleta->setRut($xml->rutEmisor.'-'.$xml->dvEmisor);
		$pp_boleta->setCon_sin_impuesto(1);
		$pp_boleta->setEstado_boleta('Ingresada');
		$pp_boleta->setUsuario(1);
		$pp_boleta->setFecha_actualizacion(date("d-m-Y H:i:s"));
		//$pp_boleta->setFecha_actualizacion(date("Y-m-d H:i:s"));

		$pp_boleta->setRuta_boleta($nombre_boleta);
		$pp_boleta->setRuta_xml($nombre_xml);
		$res=$pp_boleta->nuevo($pp_boleta);
		if($_POST["id_boleta_antigua"]!=''){
			$res_eliminar=$pp_boleta->eliminar($_POST["id_boleta_antigua"]);
		}
		echo "<script>alert('Boleta ".$xml->numeroBoleta." subida correctamente.');location.href='../subir_boleta.php?nid=".$id_nomina."';</script>";
		exit;
	}else{
		//err
		echo "<script>alert('Total no coincide.');location.href='../subir_boleta.php?nid=".$id_nomina."';</script>";
		exit;
	}
	//echo $xml['totalHonorarios'];exit;
}else{
	echo "<script>alert('Debe subir archivo xml.');location.href='../subir_boleta.php?nid=".$id_nomina."';</script>";
	exit;
}
?>
