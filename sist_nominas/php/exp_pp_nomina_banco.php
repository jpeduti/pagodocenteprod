<?php
include_once('../DAL/pp_nomina.php');
include_once('../DAL/pp_nomina_detalle.php');
include_once('../DAL/pp_profesor.php');
include_once('../DAL/pp_banco.php');
$pp_nomina = new pp_nomina();
$pp_nomina_detalle = new pp_nomina_detalle();
$pp_profesor = new pp_profesor();
$pp_banco = new pp_banco();

$nombre_archivo = 'nomina '.$_GET["id"].'.txt';

$txtFile = fopen($nombre_archivo, "w") or die("Unable to open file!");


$res_nomina = $pp_nomina->buscarId($_GET["id"]);
$lst_nomina = $pp_nomina_detalle->traerDetallePagos($_GET["id"]);
//print_r($lst_nomina);exit;
$txt='';
foreach($lst_nomina as $i){
	$res_profesor = $pp_profesor->buscarRut($i["rut"]);
	if(sizeof($res_profesor)>0){
		$res_profesor=$res_profesor[0];

		$res_banco = $pp_banco->buscarId($res_profesor["id_banco"]);
		$res_banco=$res_banco[0];
		//modalidad de pago largo 1 (3 en duro)
		$r='3';
		//cod banco largo 3
		if(strlen($res_banco["codigo_banco"])==1){
			$r=$r.'00'.$res_banco["codigo_banco"];
		}
		if(strlen($res_banco["codigo_banco"])==2){
			$r=$r.'0'.$res_banco["codigo_banco"];
		}
		if(strlen($res_banco["codigo_banco"])==3){
			$r=$r.$res_banco["codigo_banco"];
		}
		//cta abono profesor largo 18
		$cuenta = str_pad($res_profesor["cta_banco"], 18, " ", STR_PAD_RIGHT);
		$r=$r.$cuenta;

		//monto largo 13
		$monto = str_pad($i["liquido"], 13, " ", STR_PAD_RIGHT);
		$r=$r.$monto;

		//rut largo 11
		$rut=str_replace("-","",$i["rut"]);
		/*
		if(strlen($rut)==8){
			$num_caracteres=41;
		}else{
			$num_caracteres=40;	
		}
		*/
		$num_caracteres=40;
		$rut = str_pad($rut, 11, " ", STR_PAD_RIGHT);

		$r=$r.$rut;

		//nombre largo 40
		$nombre = $res_profesor["nombre"].' '.$res_profesor["paterno"].' '.$res_profesor["materno"];
		$nombre=str_replace("Ñ","N",$nombre);
		$nombre = str_pad($nombre, $num_caracteres, " ", STR_PAD_RIGHT);
		$r=$r.$nombre;

		//codigo sucursal entrega largo 3
		
		$r=$r.'000';
		//echo $r."\r\n";
		$txt=$txt.$r."\r\n";
	}
}


fwrite($txtFile, $txt);
fclose($txtFile);

header('Content-Description: File Transfer');
header('Content-Disposition: attachment; fi/*lename='.basename($nombre_archivo));
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($nombre_archivo));
header("Content-Type: text/plain");
readfile($nombre_archivo);

?>
