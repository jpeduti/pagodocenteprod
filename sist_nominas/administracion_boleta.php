<?php
include_once("valida_session.php");
include_once("DAL/pp_tipo_nomina.php");
$tipo_nomina = new pp_tipo_nomina();
$lst_tipo_nomina = $tipo_nomina->Todos();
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
	<title>Sistema Nominas</title>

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
					<div class="row">
						<h4>Administración boletas</h4>
						<div class="col-md-12">
							<table width="100%"  id="pp_boleta-grd">
								<thead>
									<tr>
										<th>Profesor</th>
										<th>Nomina</th>
										<!--<th>Fecha boleta</th>-->
										<th>Fecha Ingreso</th>
										<th>Numero</th>
										<th>Monto</th>
										<th>Impuesto</th>
										<th>Liquido</th>
										<th>PDF</th>
										<th>XML</th>
										<th>Estado</th>
										<th>Ingresar/Eliminar</th>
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
		tabla= $('#pp_boleta-grd').DataTable( {
			'processing': true,
			'serverSide': true,
			'ajax': 'php/administracion_boleta.php',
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
	function ingresar_boleta(id,rut,id_boleta){
		window.open('docentes/subir_boleta.php?nid='+id+'&rid='+rut+'&boldid='+id_boleta,'_blank');
	}
	function eliminar(id){
		if(confirm('¿Esta seguro de eliminar este registro?')){
		$.ajax({
				type:'GET',
				url:'php/pp_boleta.php',
				data:'eliminar='+id,
				success: function(data){
					response = JSON.parse(data);
					if(response.success)
					{
						$('#pp_boleta-grd').DataTable().ajax.reload();
					}
					else
					{
						$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
					}
				}
			});
		}
	}
	</script>
</body>
</html>