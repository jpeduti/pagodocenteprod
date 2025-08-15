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
						<h4>Administración nominas</h4>
					</div>
					<div class="row">
						<div class="col-md-4">
							<label for="fecha">Fecha desde:</label>
							<input type="text" id="fecha" name="fecha" value="<?php echo date("d-m-Y");?>" class="form-control" />
						</div>
						<div class="col-md-4">
							<label for="fecha">Fecha hasta:</label>
							<input type="text" id="fecha_hasta" name="fecha_hasta" value="<?php echo date("d-m-Y");?>" class="form-control" />
						</div>
						<div class="col-md-2">
							<p></p>
							<button class="button button-3d nomargin" id="btnFiltrar" name="btnFiltrar">Filtrar</button>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<br/>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<table width="100%"  id="pp_nomina_admin-grd">
								<thead>
									<tr>
										<th>Nº nomina</th>
										<th>Descripcion</th>
										<th>Fecha carga</th>
										<th>Tipo nomina</th>
										<th>Mes pago</th>
										<th>Cant registros</th>
										<th>Total</th>
										<th>Estado</th>
										<th>Cambiar Estado</th>
										
										<th>Fecha actualizacion</th>
										<th>Editar/Exportar</th>
										<th>Eliminar</th>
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
	<!--<script type="text/javascript" src="js/pp_nomina_admin.js"></script>-->
	
	<script>
		$(document).ready(function() {

			$('#btnFiltrar').on('click',function(){
				var fecha = $('#fecha').val();
				var fecha_hasta = $('#fecha_hasta').val();
				filtrar(fecha,fecha_hasta);
			});
			$('#fecha').datepicker({
				autoclose: true,
				format: "dd-mm-yyyy",
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			});
			$('#fecha_hasta').datepicker({
				autoclose: true,
				format: "dd-mm-yyyy",
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			});
			//filtrarAgenda(edificio,fecha);
			$('#btnFiltrar').click();
		});
		function modificar_detalle(id_nomina){
			window.open("administracion_nominas_detalle.php?nid="+id_nomina,'_blank');
			return false;
		}
		function exportar_nomina(nid){
			window.open('php/exp_carga_boleta_detalle.php?nid='+nid,'_blank');
			return false;
		}
		function eliminar(id){
			if(confirm('¿Esta seguro de eliminar este registro?')){
			$.ajax({
					type:'GET',
					url:'php/pp_nomina_admin.php',
					data:'eliminar='+id,
					success: function(data){
						response = JSON.parse(data);
						if(response.success)
						{
							$('#pp_nomina_admin-grd').DataTable().ajax.reload();
						}
						else
						{
							$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
						}
					}
				});
			}
		}
		function filtrar(fecha,fecha_hasta){
			$('#pp_nomina_admin-grd').DataTable( {
				'processing': true,
				'serverSide': true,
				'bDestroy': true,
				'ajax': 'php/pp_nomina_admin.php?fecha='+fecha+'&fecha_hasta='+fecha_hasta,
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
		function cambiar_estado(id_solicitud,id_estado){
			if(confirm('¿Esta seguro de cambiar estado a este registro?')){
				$.ajax({
					type:'GET',
					url:'php/pp_nomina_admin.php',
					data:'cambiar_estado='+id_solicitud+'&id_estado='+id_estado,
					success: function(data){
						response = JSON.parse(data);
						if(response.success)
						{
							alert("Estado actualizado");
							$('#btnFiltrar').click();
						}
						else
						{
							$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
						}
					}
				});
				
			}
			return false;

		}
	</script>
</body>
</html>