<?php
include_once("valida_session.php");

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

					<table>
						<tr>
							<td>RAZÓN SOCIAL:</td>
							<td>Universidad de Artes, Ciencias y Comunicación UNIACC</td>
						</tr>
						<tr>
							<td>RUT:</td>
							<td>71.602.500-4</td>
						</tr>
						<tr>
							<td>GIRO:</td>
							<td>Universidades</td>
						</tr>
						<tr>
							<td>DIRECCIÓN:</td>
							<td>Avenida Salvador Nº1200, Providencia, Santiago – Chile</td>
						</tr>
						<tr>
							<td>TELÉFONO:</td>
							<td>(56-2) 226406000</td>
						</tr>
						<tr>
							<td>Correo Consultas:</td>
							<td>boletasdocentes@uniacc.cl</td>
						</tr>
					</table>
					<!--
					<div class="row">
						<div class="col-md-2">
							<label>Mes:</label>
							<select class="form-control" id="mes" name="mes">
								<?php
								/*
								$sel='';
								for($x=1;$x<13;$x++){
									if(date("m")==$x){
										$sel=' selected="selected" ';
									}else{
										$sel='';
									}
								*/
								?>
								<option <?php echo $sel;?>  value="<?php echo $x; ?>"><?php echo $x; ?></option>
								
								<?php 
								//}
								?>
							</select>
						</div>
						<div class="col-md-2">
							<label for="ano_p">Año:</label>
							<input type="text" id="ano_p" name="ano_p" value="<?php //echo date("Y");?>" class="form-control" />
						</div>
						<div class="col-md-2">
							<button style="float: right;" class="button button-3d " id="btnFiltrar" name="btnFiltrar" >Consultar</button>
						</div>
					</div>
					-->
					<div class="row">
						<div class="col-md-12">
							<br/>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<table width="100%"  id="pagos_docente-grd">
								<thead>
									<tr>
										<!--<th>Nº nomina</th>-->
										<!--<th>Descripcion</th>
										<th>Fecha</th>-->
										<!--<th>Tipo nomina</th>-->
										<th>Mes pago</th>
										<th>Descripcion</th>
										<th>Ver detalle de pago</th>

									</tr>
								</thead>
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
	$('#btnFiltrar').on('click',function(){
		var mes = $('#mes').val();
		var ano = $('#ano_p').val();
		cargarNominas(mes,ano);
	});
	$('#pagos_docente-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'searching': false,
		"lengthChange": false,
		 "info": false,
		'bDestroy': true,
		'ajax': 'php/pp_nomina.php',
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
	function seleccionar_nomina(id_nomina){
		location.href='nomina.php?nid='+id_nomina;
	}
	function subir_boleta(id_nomina){
		location.href='subir_boleta.php?nid='+id_nomina;
	}
	function cargarNominas(mes,ano){
		$('#pagos_docente-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'bDestroy': true,
		'ajax': 'php/pp_nomina.php?mes='+mes+'&ano='+ano,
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
	}
	</script>
</body>
</html>
