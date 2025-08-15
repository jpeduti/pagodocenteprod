<?php
include_once("valida_session.php");
include_once("DAL/pp_nomina.php");
$pp_nomina = new pp_nomina();
$res_nomina = $pp_nomina->buscarIdMd5($_GET["nid"]);
$res_nomina=$res_nomina[0];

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
						<h4>Ingreso boleta</h4>
						<div class="col-md-12">
							<h5>Seleccionar docente</h5>
							<table width="100%" class="table"  id="pp_ingreso_boleta-grd">
								<thead>
									<tr>
										<th>Rut profesor</th>
										<th>Nombres</th>
										<th>Apellidos</th>
										<th>Total a pagar</th>
										<th>Fecha boleta</th>
										<th>Numero</th>
										<th>Monto</th>
										<th>Impuesto</th>
										<th>Liquido</th>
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
		cargarBoletaDetalle(<?php echo $res_nomina["id_nomina"];?>);
	} );
	function seleccionar_docente_ingreso(rut,total){
		ingresar_boleta_ingreso(rut,'<?php echo $_GET["nid"];?>',total);
		return false;
	}
	function seleccionar_docente(rut,total,imp){
		ingresar_boleta(rut,'<?php echo $_GET["nid"];?>',total,imp);
		return false;
	}
	function ingresar_boleta_ingreso(rut,nid,total){

		location.href='ingresar_boleta.php?nid='+nid+'&pid='+rut+'&total='+total;
		return false;
	}
	function ingresar_boleta(rut,nid,total,imp){
		
		$.ajax({
			type:'GET',
			url:'php/pp_boleta.php',
			data:'ingresar_boleta='+nid+'&rut='+rut+'&total='+total+'&imp='+imp,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					//cargarBoletaDetalle(<?php //echo $res_nomina["id_nomina"];?>);
					$('#pp_ingreso_boleta-grd').DataTable().ajax.reload();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
				}
			}
		});
		return false;
		//location.href='ingresar_boleta.php?nid='+nid+'&pid='+rut+'&total='+total;
		//return false;
	}
	function eliminar_boleta(rut){
		var id_nomina='<?php echo $res_nomina["id_nomina"];?>';
		if(confirm('¿Esta seguro de eliminar este registro?')){
		$.ajax({
				type:'GET',
				url:'php/pp_boleta.php',
				data:'eliminar_boleta='+id_nomina+'&rut='+rut,
				success: function(data){
					response = JSON.parse(data);
					if(response.success)
					{
						//cargarBoletaDetalle(<?php //echo $res_nomina["id_nomina"];?>);
						$('#pp_ingreso_boleta-grd').DataTable().ajax.reload();
					}
					else
					{
						$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
					}
				}
			});
		}
	}
	function cargarBoletaDetalle(id_nomina){
		$('#pp_ingreso_boleta-grd').DataTable( {
			'processing': true,
			'serverSide': true,
			'bDestroy': true,
			'ajax': 'php/carga_boleta_detalle.php?id_nomina='+id_nomina,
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