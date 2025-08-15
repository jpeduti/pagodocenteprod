<?php
include_once("valida_session.php");
include_once("DAL/pp_nomina.php");
$pp_nomina = new pp_nomina();
$res_nomina = $pp_nomina->buscarId($_GET["nid"]);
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

				<div class="container clearfix" style="width:90%">
					<div class="row">
						<h4>Detalle nomina</h4>
					</div>
					<div class="row">
						<div class="col-md-12">
							<br/>
							<input type="hidden" name="nid" id="nid" value="<?php echo $res_nomina["id_nomina"];?>">

							<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_nomina_detalle"  id="btnAgregarpp_nomina_detalle" name="btnAgregarpp_nomina_detalle" style="float: right;">+ Agregar</button>
							<br/>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<table width="100%" class="table"  id="pp_nomina_detalle_editars-grd">
								<thead>
									<tr>
										<th>Acciones</th>
										<!--<th>N_contrato</th>
										<th>Tipo_programa</th>
										<th>Modalidad</th>
										<th>Jornada</th>
										<th>Facultad</th>
										<th>Escuela</th>
										<th>Carrera</th>-->
										<th>Idcartola</th>
										<th>Rut</th>
										<th>Nombres</th>
										<th>Ap paterno</th>
										<th>Ap materno</th>
										<th>Asignaturas</th>
										<!--<th>Cod_asig</th>-->
										<th>Seccion</th>
										<!--<th>Alumnos</th>
										<th>Categoria</th>
										<th>Fecha_inicio</th>
										<th>Fecha_termino</th>
										<th>Costo_total</th>-->
										<th>Clases dictadas</th>
										<th>Monto cuota</th>
										<!--<th>Observacion_escuela</th>
										<th>Observacion_docencia</th>
										<th>Observacion_rrhh</th>-->
										<th>Id boleta</th>
										<th>Monto pago</th>
										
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
	<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_nomina_detalle" role="dialog" aria-labelledby="modalpp_nomina_detalle" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_nomina_detalle">Detalle nomina</h4>
						</div>
						<div class="modal-body">
							<form id="frmpp_nomina_detalle" name="frmpp_nomina_detalle" class="nobottommargin" action="#" method="post">
								<!--<div class="col-md-4" style="display: none;">
									<label for="id_nomina">Id nomina:</label>
									<input type="text" id="id_nomina" name="id_nomina" value="" class="form-control" />
								</div>-->
								<!--
								<div class="col-md-4">
									<label for="n_contrato">N contrato:</label>
									<input type="text" id="n_contrato" name="n_contrato" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="tipo_programa">Tipo programa:</label>
									<input type="text" id="tipo_programa" name="tipo_programa" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="modalidad">Modalidad:</label>
									<input type="text" id="modalidad" name="modalidad" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="jornada">Jornada:</label>
									<input type="text" id="jornada" name="jornada" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="facultad">Facultad:</label>
									<input type="text" id="facultad" name="facultad" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="escuela">Escuela:</label>
									<input type="text" id="escuela" name="escuela" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="carrera">Carrera:</label>
									<input type="text" id="carrera" name="carrera" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="idcartola">Idcartola:</label>
									<input type="text" id="idcartola" name="idcartola" value="" class="form-control" />
								</div>
								-->
								<div class="col-md-4">
									<label for="rut">Rut:</label>
									<input type="text" id="rut" name="rut" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="nombres">Nombres:</label>
									<input type="text" id="nombres" name="nombres" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="ap_paterno">Ap paterno:</label>
									<input type="text" id="ap_paterno" name="ap_paterno" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="ap_materno">Ap materno:</label>
									<input type="text" id="ap_materno" name="ap_materno" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="asignaturas">Asignaturas:</label>
									<input type="text" id="asignaturas" name="asignaturas" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="cod_asig">Cod asig:</label>
									<input type="text" id="cod_asig" name="cod_asig" value="" class="form-control" />
								</div>
								<!--
								<div class="col-md-4">
									<label for="seccion">Seccion:</label>
									<input type="text" id="seccion" name="seccion" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="alumnos">Alumnos:</label>
									<input type="text" id="alumnos" name="alumnos" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="categoria">Categoria:</label>
									<input type="text" id="categoria" name="categoria" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_inicio">Fecha inicio:</label>
									<input type="text" id="fecha_inicio" name="fecha_inicio" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_termino">Fecha termino:</label>
									<input type="text" id="fecha_termino" name="fecha_termino" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="costo_total">Costo total:</label>
									<input type="text" id="costo_total" name="costo_total" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="clases_dictadas">Clases dictadas:</label>
									<input type="text" id="clases_dictadas" name="clases_dictadas" value="" class="form-control" />
								</div>
								-->
								<div class="col-md-4">
									<label for="monto_cuota">Monto cuota:</label>
									<input type="text" id="monto_cuota" name="monto_cuota" value="" class="form-control" />
								</div>
								<!--
								<div class="col-md-4">
									<label for="observacion_escuela">Observacion escuela:</label>
									<input type="text" id="observacion_escuela" name="observacion_escuela" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="observacion_docencia">Observacion docencia:</label>
									<input type="text" id="observacion_docencia" name="observacion_docencia" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="observacion_rrhh">Observacion rrhh:</label>
									<input type="text" id="observacion_rrhh" name="observacion_rrhh" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_boleta">Id boleta:</label>
									<input type="text" id="id_boleta" name="id_boleta" value="" class="form-control" />
								</div>
								-->	
								<div class="col-md-4">
									<label for="monto_pago">Monto pago:</label>
									<input type="text" id="monto_pago" name="monto_pago" value="" class="form-control" />
								</div>
								<!--
								<div class="col-md-4">
									<label for="fecha_actualizacion">Fecha actualizacion:</label>
									<input type="text" id="fecha_actualizacion" name="fecha_actualizacion" value="" class="form-control" />
								</div>-->
								<div class="col_full nobottommargin">
									<br/>
									<button class="button button-3d button-black nomargin" id="btnGuardarpp_nomina_detalle" name="btnGuardarpp_nomina_detalle" value="">Guardar</button>
									<div id="mensaje"></div>
									<input type="hidden" id="id" name="id" value="<?php echo $_GET["nid"];?>" />
									<input type="hidden" id="id_nomina" name="id_nomina" value="<?php echo $_GET["nid"];?>" />
									<input type="hidden" id="accion" name="accion" value="nuevo" />
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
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
			var tabla  ;
				filtrar_detalle(<?php echo $res_nomina["id_nomina"];?>);
			
			$('#rut').on('blur',function(){
				var rut = $('#rut').val();

				if(rut!=''){
					$.ajax({
						type:'GET',
						url:'php/pp_profesor.php',
						data:'buscar_rut='+rut,
						success: function(data){
							response = JSON.parse(data);
							if(response.success)
							{
								$('#nombres').val(response.res[0].nombre);
								$('#ap_paterno').val(response.res[0].paterno);
								$('#ap_materno').val(response.res[0].materno);

								return false;
							}
							else
							{
								alert('El docente '+rut+' no existe.');
								return false;
							}
						}
					});
				}
			});
		});
		function filtrar_detalle(id_nomina){
			tabla=$('#pp_nomina_detalle_editars-grd').DataTable( {
				'processing': true,
				'serverSide': true,
				'bDestroy': true,
				"scrollX": true,
				'ajax': 'php/pp_nomina_detalle.php?id_nomina='+id_nomina,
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
		function subir_boleta(id_nomina,rut,id_boleta){
			window.open('docentes/subir_boleta.php?nid='+id_nomina+'&rid='+rut+'&boldid='+id_boleta,'_blank');
		}
	</script>
	<script type="text/javascript" src="js/pp_nomina_detalles.js"></script>
	
</body>
</html>