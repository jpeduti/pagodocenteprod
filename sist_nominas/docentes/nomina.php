<?php
include_once("../DAL/pp_nomina.php");
include_once("../DAL/pp_nomina_detalle.php");
include_once("valida_session.php");

$pp_nomina = new pp_nomina();
$pp_nomina_detalle = new pp_nomina_detalle();

$id_nomina = $_GET["nid"];

$lst_detalle = $pp_nomina_detalle->buscarIdNominaRut($id_nomina,$_SESSION["rut"]);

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