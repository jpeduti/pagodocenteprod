<?php
include_once("../DAL/pp_nomina.php");
include_once('../DAL/pp_boleta.php');
include_once("../DAL/pp_nomina_detalle.php");
include_once('../DAL/pp_profesor.php');

$ObjUsuario = new pp_profesor();

if(!isset($_GET['rid'])){
	include_once("valida_session.php");
}
if(isset($_GET['rid'])){
	$_SESSION["rut"]=$_GET['rid'];
	$res=$ObjUsuario->buscarRut($_SESSION["rut"]);
	@@session_start();
	$_SESSION["id_profesor"]=$res[0]["id_profesor"];
	//$_SESSION["ci_profesor"]=$res[0]["ci_profesor"];
	$_SESSION["nombre"]=$res[0]["nombre"].' '.$res[0]["paterno"].' '.$res[0]["materno"];
	$_SESSION["rut"]=$res[0]["rut"];
}
$pp_nomina = new pp_nomina();
$pp_nomina_detalle = new pp_nomina_detalle();
$pp_boleta = new pp_boleta();

$id_nomina = $_GET["nid"];
$id_boleta_antigua='';
$lst_detalle = $pp_nomina_detalle->buscarIdNominaRut($id_nomina,$_SESSION["rut"]);
//buscarsi tiene boleta en la pp_boleta

$res_boleta = $pp_boleta->buscarIdNominaRut($id_nomina,$_SESSION['rut']);
//print_r($res_boleta);exit;
if(isset($_GET['rid'])){
	$res_boleta=array();
	$id_boleta_antigua=$_GET['boldid'];
}
?>


<!DOCTYPE html>
<html dir="ltr" lang="es-ES">
<head>

	<meta http-equiv="content-type" content="text/html; charset=utf-8" />

	
	<!-- Stylesheets
	============================================= -->
	<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="css/bootstrap.css" type="text/css" />
	<link rel="stylesheet" href="css/style.css" type="text/css" />
	<link rel="stylesheet" href="css/dark.css" type="text/css" />
	<link rel="stylesheet" href="css/font-icons.css" type="text/css" />
	<link rel="stylesheet" href="css/animate.css" type="text/css" />
	<link rel="stylesheet" href="css/magnific-popup.css" type="text/css" />
	<link rel="stylesheet" href="css/dt/jquery.dataTables.min.css" type="text/css" />
	 <link type="text/css" href="css/bootstrap.min.css" />
	<link type="text/css" href="css/bootstrap-timepicker.min.css" />
	<link rel="stylesheet" href="css/responsive.css" type="text/css" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php
	//include("favicon.php");
	?>
	<!-- Document Title
	============================================= -->
	<title>Uniacc</title>

</head>

<body class="stretched">

	<!-- Document Wrapper
	============================================= -->
	<div id="wrapper" class="clearfix">

		<!-- Header
		============================================= -->
		<?php 
		include("menu.php");
		 ?>

		

		<!-- Content
		============================================= -->
		<section id="content" style="margin-bottom: 0px;">

			<div class="content-wrap">

				<div class="container clearfix">
					<h4>Pago Honorarios</h4>
					
					
					<div class="row">
						<div class="col-md-12">
							<label>Nombre: <?php echo $_SESSION["nombre"];?></label>
							<br/>
							<label>Rut: <?php echo $_SESSION["rut"];?></label>
							<br/>
						</div>
					</div>
					<?php
					if(sizeof($res_boleta)==0){
					?>
					<div class="row">
						<form name="frmBoleta" id="frmBoleta" method="post" enctype="multipart/form-data" action="php/subir_boleta.php">
							<label><svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="yellow" class="bi bi-exclamation-triangle" viewBox="0 0 16 16" >
  <path d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.15.15 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.2.2 0 0 1-.054.06.1.1 0 0 1-.066.017H1.146a.1.1 0 0 1-.066-.017.2.2 0 0 1-.054-.06.18.18 0 0 1 .002-.183L7.884 2.073a.15.15 0 0 1 .054-.057m1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767z"/>
  <path d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z"/>
</svg>  Debe emitir una sola boleta por el monto bruto indicado en la plataforma.</label>
							
							<div class="col-md-12">
								<br/>
								<label>Subir boleta y XML</label>
								<br><h6>(El archivo XML lo env&iacute;a directo el SII a su correo personal al momento de emitir la boleta de honorarios)</h6>
							</div>
							<div class="col-md-6">
								<br/>
								<label>Boleta</label>
								<input type="file" name="boleta" id="boleta" accept="application/pdf" >
							</div>
							<div class="col-md-6">
								<br/>
								<label>XML</label>
								<input type="file" name="xml" id="xml" accept="text/xml" >
							</div>
							<div class="col-md-12">
								<br/>
								<input type="hidden" name="nid" id="nid" value="<?php echo $_GET['nid'];?>">
								<input type="hidden" name="id_boleta_antigua" id="id_boleta_antigua" value="<?php echo $id_boleta_antigua;?>">
								<button type="submit" id="btnSubir" name="btnSubir" style="float: right;" class="btn btn-success">Subir</button>
							</div>
						</form>
					</div>
					<?php
					}
					if(sizeof($res_boleta)>0){
					?>
					<div class="row">
						<div class="col-md-12">
							<br/>
							<label>Boleta</label>
							<a target="_blank" href="php/boletas/<?php echo $_SESSION['rut'].'/'.$res_boleta[0]['ruta_boleta'];?>">Descargar boleta subida</a>
						</div>
						
					</div>
					<?php
					}
					?>
					<div class="row">
						<div class="col-md-12">
							<br/>
							<br/>
							<br/>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<table width="100%"  id="detalle-grd">
								<thead>
									<tr>
										<!--<th>Escuela</th>
										<th>Carrera</th>
										<th>Cod. Asignatura</th>-->
										<th>Nombre Asignatura</th>
										<th>Sección</th>
										<!--<th>Clases dictadas</th>-->
										<th>Monto cuota</th>
									</tr>
								</thead>
								<?php
								$total=0;
								foreach ($lst_detalle as $i) {
									$total=$total+$i["monto_cuota"];
								?>
								<tr>
									<!--<td><?php //echo $i["escuela"];?></td>
									<td><?php //echo $i["carrera"];?></td>
									<td><?php //echo $i["cod_asig"];?></td>-->
									<td><?php echo $i["asignaturas"];?></td>
									<td><?php echo $i["seccion"];?></td>
									<!--<td><?php //echo $i["clases_dictadas"];?></td>-->
									<td><?php echo number_format($i["monto_cuota"],0,",",".");?></td>
								</tr>
								<?php
								}

								?>
								<tfoot>
								<tr>
									<!--<th></th>
									<th></th>
									<th></th>
									<th></th>-->
									<th></th>
									<th></th>
									<th>Total Bruto Honorarios $ <?php echo number_format($total,0,",",".");?></th>
								</tr>
								</tfoot>
							</table>
						</div>
					</div>
					
				</div>

			</div>

		</section>

		<!-- Footer
		============================================= -->
		<?php include("footer.php");  ?><!-- #footer end -->

	</div><!-- #wrapper end -->
	
	<!-- Go To Top
	============================================= -->
	<div id="gotoTop" class="icon-angle-up"></div>
	
	<!-- External JavaScripts
	============================================= -->
	<script type="text/javascript" src="js/jquery.js"></script>
	<script type="text/javascript" src="js/plugins.js"></script>

	<!-- Footer Scripts
	============================================= -->
	<script type="text/javascript" src="js/functions.js"></script>
	<script type="text/javascript" src="js/jquery.validate.js"></script>
	<script type="text/javascript" src="js/dt/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="js/datepicker.js"></script>
	<script>
		$(document).ready(function() {
		$('#detalle-grd').DataTable( {
		'processing': false,
		'serverSide': false,
		'bDestroy': true,
		"bPaginate": false,
		
		'language': {
			'sProcessing':     'Procesando...',
			'sLengthMenu':     'Mostrar _MENU_ registros',
			'sZeroRecords':    'No se encontraron resultados',
			'sEmptyTable':     'Ningún dato disponible en esta tabla',
			'sInfo':           'Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros',
			'sInfoEmpty':      'Mostrando registros del 0 al 0 de un total de 0 registros',
			'sInfoFiltered':   '(filtrado de un total de _MAX_ registros)',
			'sInfoPostFix':    '',
			'sSearch':         'Buscar:',
			'sUrl':            '',
			'sInfoThousands':  ',',
			'sLoadingRecords': 'Cargando...',
			'oPaginate': {
				'sFirst':    'Primero',
				'sLast':     'Último',
				'sNext':     'Siguiente',
				'sPrevious': 'Anterior'
			},
			'oAria': {
				'sSortAscending':  ': Activar para ordenar la columna de manera ascendente',
				'sSortDescending': ': Activar para ordenar la columna de manera descendente'
			}
		}
		} );
		} );
	</script>
</body>
</html>
